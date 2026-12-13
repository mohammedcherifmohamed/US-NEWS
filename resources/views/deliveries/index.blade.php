@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Livraisons')
@section('page-title', auth()->user()->hasRole('Livreur') ? 'Mes livraisons' : 'Livraisons')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <form method="GET" action="{{ route('deliveries.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
    <select name="status" class="inp w-auto">
      <option value="">Tous les statuts</option>
      @foreach ($statuses as $st)
        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
      @endforeach
    </select>

    @if (! auth()->user()->hasRole('Livreur'))
      <select name="employee_id" class="inp w-auto">
        <option value="">Tous les livreurs</option>
        @foreach ($employees as $emp)
          <option value="{{ $emp->id }}" {{ (string) request('employee_id') === (string) $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
        @endforeach
      </select>

      <select name="hotel_id" class="inp w-auto">
        <option value="">Tous les hôtels</option>
        @foreach ($hotels as $h)
          <option value="{{ $h->id }}" {{ (string) request('hotel_id') === (string) $h->id ? 'selected' : '' }}>{{ $h->name }}</option>
        @endforeach
      </select>

      <input type="date" name="date" value="{{ request('date') }}" class="inp w-auto">
    @endif

    <button type="submit" class="btn">Filtrer</button>
    @if (request()->hasAny(['status', 'employee_id', 'hotel_id', 'date']))
      <a href="{{ route('deliveries.index') }}" class="btn text-mu">Réinitialiser</a>
    @endif
  </form>

  @can('create deliveries')
    <a href="{{ route('deliveries.create') }}" class="btn btn-p">
      <i data-lucide="plus" class="w-4 h-4"></i>
      <span>Nouvelle livraison</span>
    </a>
  @endcan
</div>

<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">N°</th>
          <th class="py-3 px-4 font-medium">Hôtel</th>
          <th class="py-3 px-4 font-medium">Produit</th>
          <th class="py-3 px-4 font-medium">Qté</th>
          <th class="py-3 px-4 font-medium">Date prévue</th>
          @if (! auth()->user()->hasRole('Livreur'))
            <th class="py-3 px-4 font-medium">Livreur</th>
          @endif
          <th class="py-3 px-4 font-medium">Statut</th>
          <th class="py-3 px-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($deliveries as $delivery)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-mono text-xs font-medium">
              <a href="{{ route('deliveries.show', $delivery) }}" class="text-ac hover:underline">{{ $delivery->number }}</a>
            </td>
            <td class="py-3 px-4 font-medium">{{ $delivery->hotel->name }}</td>
            <td class="py-3 px-4 text-mu">{{ $delivery->product->name }}</td>
            <td class="py-3 px-4">{{ $delivery->quantity }}</td>
            <td class="py-3 px-4 text-mu">{{ $delivery->planned_date->format('d/m/Y') }}</td>
            @if (! auth()->user()->hasRole('Livreur'))
              <td class="py-3 px-4 text-mu">{{ $delivery->assignedEmployee?->name ?? 'Non assigné' }}</td>
            @endif
            <td class="py-3 px-4">
              @php
                $badge = match($delivery->status) {
                  'Livrée' => 'bg-ok/10 text-ok',
                  'Échec' => 'bg-ko/10 text-ko',
                  'En cours', 'Assignée' => 'bg-as text-ac',
                  default => 'bg-wa/10 text-wa',
                };
              @endphp
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                {{ $delivery->status }}
              </span>
            </td>
            <td class="py-3 px-4 text-right">
              <a href="{{ route('deliveries.show', $delivery) }}" class="btn text-xs py-1 px-2.5">Détails</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="py-8 px-4 text-center text-mu">Aucune livraison trouvée.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div>
  {{ $deliveries->links() }}
</div>
@endsection
