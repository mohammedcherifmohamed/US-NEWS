<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HotelPurchaseController extends Controller
{
    public function store(Request $request, Hotel $hotel): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'purchased_at' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'Veuillez sélectionner un produit.',
            'purchased_at.required' => 'La date d\'achat est requise.',
            'quantity.required' => 'La quantité est requise.',
            'quantity.min' => 'La quantité doit être au moins 1.',
        ]);

        $hotel->purchases()->create($validated);

        return redirect()->route('hotels.show', $hotel)
            ->with('success', 'Achat enregistré dans l\'historique.');
    }
}
