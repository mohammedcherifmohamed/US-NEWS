<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Delivery;
use App\Models\FieldReport;
use App\Models\Hotel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class FieldReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = FieldReport::query()->with(['hotel', 'employee', 'delivery']);

        if ($user->hasRole(User::ROLE_LIVREUR)) {
            $query->where('employee_id', $user->id);
        } else {
            $query->where('status', '!=', FieldReport::STATUS_BROUILLON);

            if ($employeeId = $request->input('employee_id')) {
                $query->where('employee_id', $employeeId);
            }
            if ($hotelId = $request->input('hotel_id')) {
                $query->where('hotel_id', $hotelId);
            }
            if ($date = $request->input('date')) {
                $query->whereDate('report_date', $date);
            }
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                    ->orWhere('client_feedback', 'like', "%{$search}%")
                    ->orWhereHas('hotel', fn ($hq) => $hq->where('name', 'like', "%{$search}%"));
            });
        }

        $reports = $query->orderByDesc('report_date')->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $statuses = FieldReport::STATUSES;
        $employees = User::where('role', User::ROLE_LIVREUR)->orderBy('name')->get();
        $hotels = Hotel::where('status', '!=', Hotel::STATUS_INACTIF)->orderBy('name')->get();

        return view('reports.index', compact('reports', 'statuses', 'employees', 'hotels'));
    }

    public function create(Request $request): View
    {
        $deliveries = Delivery::with(['hotel', 'product'])
            ->where('assigned_employee_id', $request->user()->id)
            ->orderByDesc('planned_date')
            ->get();

        return view('reports.create', compact('deliveries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'delivery_id' => ['required', 'exists:deliveries,id'],
            'report_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'client_feedback' => ['required', 'string'],
            'observations' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'action' => ['required', 'in:draft,submit'],
        ], [
            'delivery_id.required' => 'Veuillez sélectionner une livraison.',
            'report_date.required' => 'La date est requise.',
            'quantity.required' => 'La quantité est requise.',
            'client_feedback.required' => 'Le retour client est requis.',
        ]);

        $delivery = Delivery::where('id', $validated['delivery_id'])
            ->where('assigned_employee_id', $user->id)
            ->firstOrFail();

        $status = $validated['action'] === 'submit'
            ? FieldReport::STATUS_A_VALIDER
            : FieldReport::STATUS_BROUILLON;

        $report = FieldReport::create([
            'number' => FieldReport::generateNumber(),
            'delivery_id' => $delivery->id,
            'employee_id' => $user->id,
            'hotel_id' => $delivery->hotel_id,
            'report_date' => $validated['report_date'],
            'quantity' => $validated['quantity'],
            'client_feedback' => $validated['client_feedback'],
            'observations' => $validated['observations'] ?? null,
            'status' => $status,
        ]);

        $this->storeAttachments($request, $report);

        if ($status === FieldReport::STATUS_A_VALIDER) {
            $this->notifyCommerciales("Nouveau rapport {$report->number} soumis par {$user->name}.", route('reports.show', $report));
        }

        return redirect()->route('reports.show', $report)
            ->with('success', $status === FieldReport::STATUS_A_VALIDER ? "Rapport {$report->number} soumis." : "Brouillon {$report->number} enregistré.");
    }

    public function show(Request $request, FieldReport $report): View
    {
        $user = $request->user();

        if ($user->hasRole(User::ROLE_LIVREUR) && $report->employee_id !== $user->id) {
            abort(403, 'Accès refusé.');
        }

        if (! $user->hasRole(User::ROLE_LIVREUR) && $report->status === FieldReport::STATUS_BROUILLON) {
            abort(403, 'Ce rapport est encore en brouillon.');
        }

        $report->load(['hotel', 'employee', 'delivery.product', 'validator', 'attachments']);

        return view('reports.show', compact('report'));
    }

    public function edit(Request $request, FieldReport $report): View
    {
        if (! $report->canBeEditedBy($request->user())) {
            abort(403, 'Ce rapport ne peut plus être modifié.');
        }

        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, FieldReport $report): RedirectResponse
    {
        $user = $request->user();

        if (! $report->canBeEditedBy($user)) {
            abort(403, 'Ce rapport ne peut plus être modifié.');
        }

        $validated = $request->validate([
            'report_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'client_feedback' => ['required', 'string'],
            'observations' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'action' => ['required', 'in:draft,submit'],
        ]);

        $status = $validated['action'] === 'submit'
            ? FieldReport::STATUS_A_VALIDER
            : FieldReport::STATUS_BROUILLON;

        $report->update([
            'report_date' => $validated['report_date'],
            'quantity' => $validated['quantity'],
            'client_feedback' => $validated['client_feedback'],
            'observations' => $validated['observations'] ?? null,
            'status' => $status,
        ]);

        $this->storeAttachments($request, $report);

        if ($status === FieldReport::STATUS_A_VALIDER) {
            $this->notifyCommerciales("Rapport {$report->number} soumis par {$user->name}.", route('reports.show', $report));
        }

        return redirect()->route('reports.show', $report)
            ->with('success', $status === FieldReport::STATUS_A_VALIDER ? 'Rapport soumis pour validation.' : 'Brouillon mis à jour.');
    }

    public function validateReport(Request $request, FieldReport $report): RedirectResponse
    {
        if ($report->isValidated()) {
            return back()->withErrors(['status' => 'Ce rapport est déjà validé et verrouillé.']);
        }

        $validated = $request->validate([
            'commercial_comment' => ['nullable', 'string'],
        ]);

        $report->update([
            'status' => FieldReport::STATUS_VALIDE,
            'commercial_comment' => $validated['commercial_comment'] ?? $report->commercial_comment,
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        return redirect()->route('reports.show', $report)
            ->with('success', 'Rapport validé et verrouillé.');
    }

    public function requestCorrection(Request $request, FieldReport $report): RedirectResponse
    {
        if ($report->isValidated()) {
            return back()->withErrors(['status' => 'Ce rapport est déjà validé et verrouillé.']);
        }

        $validated = $request->validate([
            'correction_reason' => ['required', 'string'],
            'commercial_comment' => ['nullable', 'string'],
        ], [
            'correction_reason.required' => 'Veuillez indiquer la raison de la demande de correction.',
        ]);

        $report->update([
            'status' => FieldReport::STATUS_A_CORRIGER,
            'correction_reason' => $validated['correction_reason'],
            'commercial_comment' => $validated['commercial_comment'] ?? $report->commercial_comment,
        ]);

        AppNotification::create([
            'user_id' => $report->employee_id,
            'message' => "Correction demandée sur le rapport {$report->number}.",
            'link' => route('reports.show', $report),
        ]);

        return redirect()->route('reports.show', $report)
            ->with('success', 'Demande de correction envoyée au livreur.');
    }

    public function exportPdf(Request $request, FieldReport $report): Response
    {
        $user = $request->user();
        if ($user->hasRole(User::ROLE_LIVREUR) && $report->employee_id !== $user->id) {
            abort(403, 'Accès refusé.');
        }

        $report->load(['hotel', 'employee', 'delivery.product', 'validator', 'attachments']);

        $pdf = Pdf::loadView('reports.pdf', compact('report'));

        return $pdf->download("rapport-{$report->number}.pdf");
    }

    private function storeAttachments(Request $request, FieldReport $report): void
    {
        if (! $request->hasFile('attachments')) {
            return;
        }

        foreach ($request->file('attachments') as $file) {
            if (! $file) {
                continue;
            }
            $path = $file->store("report-attachments/{$report->id}", 'public');
            $report->attachments()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    private function notifyCommerciales(string $message, string $link): void
    {
        $recipients = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_COMMERCIALE])
            ->where('status', User::STATUS_ACTIVE)
            ->pluck('id');

        foreach ($recipients as $userId) {
            AppNotification::create([
                'user_id' => $userId,
                'message' => $message,
                'link' => $link,
            ]);
        }
    }
}
