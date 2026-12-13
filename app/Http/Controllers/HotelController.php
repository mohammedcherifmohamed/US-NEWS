<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(Request $request): View
    {
        $query = Hotel::query()
            ->with('assignedAgent')
            ->withCount('purchases')
            ->withMax('purchases as last_purchase_at', 'purchased_at');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%");
            });
        }

        $status = $request->input('status');
        if ($status && in_array($status, Hotel::STATUSES, true)) {
            $query->where('status', $status);
        } else {
            // Par défaut, masquer les hôtels désactivés de la liste active
            $query->where('status', '!=', Hotel::STATUS_INACTIF);
        }

        if ($agentId = $request->input('agent_id')) {
            $query->where('assigned_agent_id', $agentId);
        }

        $hotels = $query
            ->orderByRaw('last_purchase_at IS NULL ASC')
            ->orderByDesc('last_purchase_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $agents = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_COMMERCIALE])
            ->orderBy('name')
            ->get();

        $statuses = Hotel::STATUSES;

        return view('hotels.index', compact('hotels', 'agents', 'statuses'));
    }

    public function create(): View
    {
        $agents = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_COMMERCIALE])
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();
        $statuses = Hotel::STATUSES;

        return view('hotels.create', compact('agents', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateHotel($request);
        $hotel = Hotel::create($validated);

        return redirect()->route('hotels.show', $hotel)
            ->with('success', 'Hôtel créé avec succès.');
    }

    public function show(Hotel $hotel): View
    {
        $hotel->load(['assignedAgent', 'purchases.product']);

        $firstPurchaseDate = $hotel->purchases->min('purchased_at');
        $lastPurchaseDate = $hotel->purchases->max('purchased_at');
        $totalPurchases = $hotel->purchases->count();

        $products = Product::where('status', Product::STATUS_ACTIF)
            ->orderBy('name')
            ->get();

        return view('hotels.show', compact(
            'hotel',
            'firstPurchaseDate',
            'lastPurchaseDate',
            'totalPurchases',
            'products'
        ));
    }

    public function edit(Hotel $hotel): View
    {
        $agents = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_COMMERCIALE])
            ->orderBy('name')
            ->get();
        $statuses = Hotel::STATUSES;

        return view('hotels.edit', compact('hotel', 'agents', 'statuses'));
    }

    public function update(Request $request, Hotel $hotel): RedirectResponse
    {
        $validated = $this->validateHotel($request);
        $hotel->update($validated);

        return redirect()->route('hotels.show', $hotel)
            ->with('success', 'Hôtel mis à jour avec succès.');
    }

    public function toggleStatus(Hotel $hotel): RedirectResponse
    {
        $hotel->status = $hotel->isActive() ? Hotel::STATUS_INACTIF : Hotel::STATUS_ACTIF;
        $hotel->save();

        $msg = $hotel->isActive() ? 'Hôtel réactivé.' : 'Hôtel désactivé.';

        return redirect()->route('hotels.index')->with('success', $msg);
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        try {
            $hotel->delete();
        } catch (QueryException) {
            return back()->withErrors(['delete' => 'Impossible de supprimer cet hôtel car il est lié à des livraisons. Désactivez-le à la place.']);
        }

        return redirect()->route('hotels.index')
            ->with('success', 'Hôtel supprimé avec succès.');
    }

    private function validateHotel(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'integer', Rule::in([3, 4, 5])],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'assigned_agent_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in(Hotel::STATUSES)],
            'notes' => ['nullable', 'string'],
        ], [
            'name.required' => 'Le nom de l\'hôtel est requis.',
            'city.required' => 'La ville est requise.',
            'category.required' => 'La catégorie est requise.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'status.required' => 'Le statut est requis.',
        ]);
    }
}
