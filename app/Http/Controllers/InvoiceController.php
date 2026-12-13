<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Invoice::query()->with('hotel');

        if ($search = trim((string) $request->input('q'))) {
            $query->where('code', 'like', "%{$search}%");
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $invoices = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $statuses = Invoice::STATUSES;

        return view('invoices.index', compact('invoices', 'statuses'));
    }

    public function create(): View
    {
        $hotels = Hotel::where('status', '!=', Hotel::STATUS_INACTIF)->orderBy('name')->get();

        return view('invoices.create', compact('hotels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:invoices,code'],
            'hotel_id' => ['nullable', 'exists:hotels,id'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'code.required' => 'Le code facture est requis.',
            'code.unique' => 'Ce code facture existe déjà.',
            'attachment.mimes' => 'Format non supporté (JPG, PNG, PDF).',
            'attachment.max' => 'Le fichier ne doit pas dépasser 5 Mo.',
        ]);

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('invoices', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        Invoice::create([
            'code' => $validated['code'],
            'status' => Invoice::STATUS_NON_REGLEE,
            'hotel_id' => $validated['hotel_id'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ]);

        return redirect()->route('invoices.index')
            ->with('success', 'Facture ajoutée avec le statut Non réglée.');
    }

    public function edit(Invoice $invoice): View
    {
        $hotels = Hotel::where('status', '!=', Hotel::STATUS_INACTIF)->orderBy('name')->get();
        $statuses = Invoice::STATUSES;

        return view('invoices.edit', compact('invoice', 'hotels', 'statuses'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100', Rule::unique('invoices', 'code')->ignore($invoice->id)],
            'hotel_id' => ['nullable', 'exists:hotels,id'],
            'status' => ['required', Rule::in(Invoice::STATUSES)],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'code.required' => 'Le code facture est requis.',
            'code.unique' => 'Ce code facture existe déjà.',
            'attachment.mimes' => 'Format non supporté (JPG, PNG, PDF).',
            'attachment.max' => 'Le fichier ne doit pas dépasser 5 Mo.',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $invoice->attachment_path = $file->store('invoices', 'public');
            $invoice->attachment_name = $file->getClientOriginalName();
        }

        $invoice->code = $validated['code'];
        $invoice->hotel_id = $validated['hotel_id'] ?? null;
        $invoice->status = $validated['status'];
        $invoice->save();

        return redirect()->route('invoices.index')
            ->with('success', "Facture {$invoice->code} mise à jour.");
    }

    public function toggleStatus(Invoice $invoice): RedirectResponse
    {
        $invoice->status = $invoice->isPaid()
            ? Invoice::STATUS_NON_REGLEE
            : Invoice::STATUS_REGLEE;
        $invoice->save();

        return redirect()->route('invoices.index')
            ->with('success', "Statut de la facture {$invoice->code} mis à jour : {$invoice->status}.");
    }
}
