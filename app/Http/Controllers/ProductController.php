<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::orderBy('name')->paginate(15);

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        $statuses = Product::STATUSES;

        return view('products.create', compact('statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produit ajouté au catalogue.');
    }

    public function edit(Product $product): View
    {
        $statuses = Product::STATUSES;

        return view('products.edit', compact('product', 'statuses'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product->id);
        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produit mis à jour.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->status = $product->isActive() ? Product::STATUS_INACTIF : Product::STATUS_ACTIF;
        $product->save();

        $msg = $product->isActive() ? 'Produit réactivé.' : 'Produit désactivé.';

        return redirect()->route('products.index')->with('success', $msg);
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $product->delete();
        } catch (QueryException) {
            return back()->withErrors(['delete' => 'Impossible de supprimer ce produit car il est lié à des achats ou livraisons. Désactivez-le à la place.']);
        }

        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'reference' => ['required', 'string', 'max:100', Rule::unique('products', 'reference')->ignore($ignoreId)],
            'description' => ['nullable', 'string'],
            'available_quantity' => ['required', 'integer', 'min:0'],
            'warranty_info' => ['nullable', 'string', 'max:255'],
            'maintenance_info' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(Product::STATUSES)],
        ], [
            'name.required' => 'Le nom du produit est requis.',
            'reference.required' => 'La référence est requise.',
            'reference.unique' => 'Cette référence existe déjà.',
            'available_quantity.required' => 'La quantité disponible est requise.',
            'available_quantity.min' => 'La quantité ne peut pas être négative.',
        ]);
    }
}
