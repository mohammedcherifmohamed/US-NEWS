@extends('layouts.yasratex')

@section('title', 'YASRA TEX – ' . $employee->name)
@section('page-title', 'Profil livreur : ' . $employee->name)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <div class="text-sm text-mu">
    {{ $employee->email }} {{ $employee->phone ? '• ' . $employee->phone : '' }}
  </div>
  <a href="{{ route('employees.index') }}" class="btn">Retour aux employés</a>
</div>

<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="px-5 py-3 border-b border-ln font-semibold text-base">Historique des livraisons</div>
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">N°</th>
          <th class="py-3 px-4 font-medium">Hôtel</th>
          <th class="py-3 px-4 font-medium">Produit</th>
          <th class="py-3 px-4 font-medium">Qté</th>
          <th class="py-3 px-4 font-medium">Date prévue</th>
          <th class="py-3 px-4 font-medium">Statut</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($deliveries as $delivery)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-mono text-xs">
              <a href="{{ route('deliveries.show', $delivery) }}" class="text-ac hover:underline">{{ $delivery->number }}</a>
            </td>
            <td class="py-3 px-4 font-medium">{{ $delivery->hotel->name }}</td>
            <td class="py-3 px-4 text-mu">{{ $delivery->product->name }}</td>
            <td class="py-3 px-4">{{ $delivery->quantity }}</td>
            <td class="py-3 px-4 text-mu">{{ $delivery->planned_date->format('d/m/Y') }}</td>
            <td class="py-3 px-4">{{ $delivery->status }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="py-8 px-4 text-center text-mu">Aucune livraison assignée à cet employé.</td>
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
