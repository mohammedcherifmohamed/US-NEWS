<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Delivery;
use App\Models\DeliveryHistory;
use App\Models\Hotel;
use App\Models\HotelPurchase;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Delivery::query()->with(['hotel', 'product', 'assignedEmployee']);

        if ($user->hasRole(User::ROLE_LIVREUR)) {
            $query->where('assigned_employee_id', $user->id);
        } else {
            if ($employeeId = $request->input('employee_id')) {
                $query->where('assigned_employee_id', $employeeId);
            }
            if ($hotelId = $request->input('hotel_id')) {
                $query->where('hotel_id', $hotelId);
            }
            if ($date = $request->input('date')) {
                $query->whereDate('planned_date', $date);
            }
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $deliveries = $query->orderByDesc('planned_date')->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $statuses = Delivery::STATUSES;
        $employees = User::where('role', User::ROLE_LIVREUR)->orderBy('name')->get();
        $hotels = Hotel::where('status', '!=', Hotel::STATUS_INACTIF)->orderBy('name')->get();

        return view('deliveries.index', compact('deliveries', 'statuses', 'employees', 'hotels'));
    }

    public function create(): View
    {
        $hotels = Hotel::where('status', '!=', Hotel::STATUS_INACTIF)->orderBy('name')->get();
        $products = Product::where('status', Product::STATUS_ACTIF)->orderBy('name')->get();
        $employees = User::where('role', User::ROLE_LIVREUR)->where('status', User::STATUS_ACTIVE)->orderBy('name')->get();

        return view('deliveries.create', compact('hotels', 'products', 'employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hotel_id' => ['required', 'exists:hotels,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'planned_date' => ['required', 'date'],
            'assigned_employee_id' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
        ], [
            'hotel_id.required' => 'Veuillez sélectionner un hôtel.',
            'product_id.required' => 'Veuillez sélectionner un produit.',
            'quantity.required' => 'La quantité est requise.',
            'quantity.min' => 'La quantité doit être au moins 1.',
            'planned_date.required' => 'La date prévue est requise.',
        ]);

        $status = ! empty($validated['assigned_employee_id'])
            ? Delivery::STATUS_ASSIGNEE
            : Delivery::STATUS_EN_ATTENTE;

        $delivery = Delivery::create([
            'number' => Delivery::generateNumber(),
            'hotel_id' => $validated['hotel_id'],
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'planned_date' => $validated['planned_date'],
            'assigned_employee_id' => $validated['assigned_employee_id'] ?? null,
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);

        DeliveryHistory::create([
            'delivery_id' => $delivery->id,
            'user_id' => $request->user()->id,
            'action' => 'created',
            'to_value' => $status,
            'note' => 'Livraison créée',
            'created_at' => now(),
        ]);

        return redirect()->route('deliveries.show', $delivery)
            ->with('success', "Livraison {$delivery->number} créée.");
    }

    public function show(Request $request, Delivery $delivery): View
    {
        $user = $request->user();
        if ($user->hasRole(User::ROLE_LIVREUR) && $delivery->assigned_employee_id !== $user->id) {
            abort(403, 'Accès refusé.');
        }

        $delivery->load(['hotel', 'product', 'assignedEmployee', 'histories.user', 'proofs.uploader']);

        $statuses = Delivery::STATUSES;
        $employees = User::where('role', User::ROLE_LIVREUR)->where('status', User::STATUS_ACTIVE)->orderBy('name')->get();

        return view('deliveries.show', compact('delivery', 'statuses', 'employees'));
    }

    public function updateStatus(Request $request, Delivery $delivery): RedirectResponse
    {
        $user = $request->user();
        if ($user->hasRole(User::ROLE_LIVREUR) && $delivery->assigned_employee_id !== $user->id) {
            abort(403, 'Accès refusé.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(Delivery::STATUSES)],
            'note' => ['nullable', 'string'],
        ]);

        $newStatus = $validated['status'];
        $note = trim((string) ($validated['note'] ?? ''));

        if (! $delivery->canTransitionTo($newStatus)) {
            return back()->withErrors(['status' => "Transition de {$delivery->status} vers {$newStatus} non autorisée."]);
        }

        if ($newStatus === Delivery::STATUS_ECHEC && $note === '') {
            return back()->withErrors(['note' => 'Une note expliquant la raison est obligatoire pour un échec.']);
        }

        $oldStatus = $delivery->status;
        $delivery->status = $newStatus;
        if ($note !== '') {
            $delivery->notes = $note;
        }
        $delivery->save();

        DeliveryHistory::create([
            'delivery_id' => $delivery->id,
            'user_id' => $user->id,
            'action' => 'status_change',
            'from_value' => $oldStatus,
            'to_value' => $newStatus,
            'note' => $note !== '' ? $note : null,
            'created_at' => now(),
        ]);

        if ($newStatus === Delivery::STATUS_LIVREE && $oldStatus !== Delivery::STATUS_LIVREE) {
            HotelPurchase::create([
                'hotel_id' => $delivery->hotel_id,
                'product_id' => $delivery->product_id,
                'purchased_at' => now()->toDateString(),
                'quantity' => $delivery->quantity,
            ]);
        }

        if ($newStatus === Delivery::STATUS_ECHEC && $oldStatus !== Delivery::STATUS_ECHEC) {
            $recipients = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_COMMERCIALE])
                ->where('status', User::STATUS_ACTIVE)
                ->pluck('id');
            foreach ($recipients as $recipientId) {
                AppNotification::create([
                    'user_id' => $recipientId,
                    'message' => "Livraison {$delivery->number} en échec ({$delivery->hotel->name}).",
                    'link' => route('deliveries.show', $delivery),
                ]);
            }
        }

        return redirect()->route('deliveries.show', $delivery)
            ->with('success', 'Statut de la livraison mis à jour.');
    }

    public function rescheduleOrReassign(Request $request, Delivery $delivery): RedirectResponse
    {
        $validated = $request->validate([
            'planned_date' => ['required', 'date'],
            'assigned_employee_id' => ['nullable', 'exists:users,id'],
        ]);

        $oldDate = $delivery->planned_date->format('Y-m-d');
        $newDate = $validated['planned_date'];
        $oldEmployeeId = $delivery->assigned_employee_id;
        $newEmployeeId = $validated['assigned_employee_id'] ?: null;

        if ($oldDate !== $newDate) {
            DeliveryHistory::create([
                'delivery_id' => $delivery->id,
                'user_id' => $request->user()->id,
                'action' => 'reschedule',
                'from_value' => $oldDate,
                'to_value' => $newDate,
                'note' => 'Date replanifiée',
                'created_at' => now(),
            ]);
            $delivery->planned_date = $newDate;
        }

        if ((string) $oldEmployeeId !== (string) $newEmployeeId) {
            $oldName = $delivery->assignedEmployee?->name ?? 'Non assigné';
            $newName = $newEmployeeId ? (User::find($newEmployeeId)?->name ?? 'Inconnu') : 'Non assigné';

            DeliveryHistory::create([
                'delivery_id' => $delivery->id,
                'user_id' => $request->user()->id,
                'action' => 'reassign',
                'from_value' => $oldName,
                'to_value' => $newName,
                'note' => 'Livreur réassigné',
                'created_at' => now(),
            ]);

            $delivery->assigned_employee_id = $newEmployeeId;
            if ($newEmployeeId && $delivery->status === Delivery::STATUS_EN_ATTENTE) {
                $delivery->status = Delivery::STATUS_ASSIGNEE;
            }
        }

        $delivery->save();

        return redirect()->route('deliveries.show', $delivery)
            ->with('success', 'Livraison mise à jour.');
    }

    public function uploadProof(Request $request, Delivery $delivery): RedirectResponse
    {
        $user = $request->user();
        if ($user->hasRole(User::ROLE_LIVREUR) && $delivery->assigned_employee_id !== $user->id) {
            abort(403, 'Accès refusé.');
        }

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'proof.required' => 'Veuillez sélectionner un fichier.',
            'proof.mimes' => 'Format non supporté. Formats acceptés : JPG, PNG, PDF.',
            'proof.max' => 'Le fichier ne doit pas dépasser 5 Mo.',
        ]);

        $file = $request->file('proof');
        $path = $file->store("delivery-proofs/{$delivery->id}", 'public');

        $delivery->proofs()->create([
            'uploaded_by' => $user->id,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()->route('deliveries.show', $delivery)
            ->with('success', 'Preuve ajoutée avec succès.');
    }
}
