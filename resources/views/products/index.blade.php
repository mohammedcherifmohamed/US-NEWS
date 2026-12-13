@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Produits')
@section('page-title', 'Catalogue produits')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <p class="text-sm text-mu">Gestion du catalogue produits</p>
  <a href="{{ route('products.create') }}" class="btn btn-p">
    <i data-lucide="plus" class="w-4 h-4"></i>
    <span>Nouveau produit</span>
  </a>
</div>

<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">Référence</th>
          <th class="py-3 px-4 font-medium">Nom</th>
          <th class="py-3 px-4 font-medium">Quantité</th>
          <th class="py-3 px-4 font-medium">Garantie / Maintenance</th>
          <th class="py-3 px-4 font-medium">Statut</th>
          <th class="py-3 px-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($products as $product)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-mono text-xs text-mu">{{ $product->reference }}</td>
            <td class="py-3 px-4 font-medium text-ink">
              <div>{{ $product->name }}</div>
              @if ($product->description)
                <div class="text-xs text-mu truncate max-w-xs">{{ $product->description }}</div>
              @endif
            </td>
            <td class="py-3 px-4">{{ $product->available_quantity }}</td>
            <td class="py-3 px-4 text-xs text-mu">
              @if ($product->warranty_info) <div>Garantie: {{ $product->warranty_info }}</div> @endif
              @if ($product->maintenance_info) <div>Maint.: {{ $product->maintenance_info }}</div> @endif
              @if (!$product->warranty_info && !$product->maintenance_info) — @endif
            </td>
            <td class="py-3 px-4">
              @if ($product->isActive())
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-ok/10 text-ok">Actif</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-ko/10 text-ko">Inactif</span>
              @endif
            </td>
            <td class="py-3 px-4 text-right">
              <div class="inline-flex items-center gap-2">
                <a href="{{ route('products.edit', $product) }}" class="btn text-xs py-1 px-2.5">Modifier</a>
                @can('deactivate products')
                  <form method="POST" action="{{ route('products.toggle-status', $product) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn text-xs py-1 px-2.5 {{ $product->isActive() ? 'text-ko hover:border-ko' : 'text-ok hover:border-ok' }}">
                      {{ $product->isActive() ? 'Désactiver' : 'Réactiver' }}
                    </button>
                  </form>
                @endcan
                @role('Admin')
                  <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" onsubmit="return confirm('Supprimer ce produit ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn text-xs py-1 px-2.5 text-ko hover:border-ko">Supprimer</button>
                  </form>
                @endrole
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="py-8 px-4 text-center text-mu">Aucun produit dans le catalogue.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div>
  {{ $products->links() }}
</div>
@endsection
