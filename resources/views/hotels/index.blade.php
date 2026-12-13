@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Hôtels')
@section('page-title', 'Hôtels')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <form method="GET" action="{{ route('hotels.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher (nom, ville, contact)..." class="inp max-w-xs">
    <select name="status" class="inp w-auto">
      <option value="">Actifs & Potentiels</option>
      @foreach ($statuses as $st)
        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
      @endforeach
    </select>
    <select name="agent_id" class="inp w-auto">
      <option value="">Tous les agents</option>
      @foreach ($agents as $agent)
        <option value="{{ $agent->id }}" {{ (string) request('agent_id') === (string) $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn">Filtrer</button>
    @if (request()->hasAny(['q', 'status', 'agent_id']))
      <a href="{{ route('hotels.index') }}" class="btn text-mu">Réinitialiser</a>
    @endif
  </form>

  <a href="{{ route('hotels.create') }}" class="btn btn-p">
    <i data-lucide="plus" class="w-4 h-4"></i>
    <span>Nouvel hôtel</span>
  </a>
</div>

<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">Hôtel</th>
          <th class="py-3 px-4 font-medium">Ville</th>
          <th class="py-3 px-4 font-medium">Catégorie</th>
          <th class="py-3 px-4 font-medium">Contact</th>
          <th class="py-3 px-4 font-medium">Agent</th>
          <th class="py-3 px-4 font-medium">Statut</th>
          <th class="py-3 px-4 font-medium">Dernier achat</th>
          <th class="py-3 px-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($hotels as $hotel)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-medium">
              <a href="{{ route('hotels.show', $hotel) }}" class="text-ac hover:underline">{{ $hotel->name }}</a>
            </td>
            <td class="py-3 px-4 text-mu">{{ $hotel->city }}</td>
            <td class="py-3 px-4 text-mu">{{ $hotel->category }} ★</td>
            <td class="py-3 px-4 text-mu">{{ $hotel->contact_name ?? '—' }}</td>
            <td class="py-3 px-4 text-mu">{{ $hotel->assignedAgent?->name ?? '—' }}</td>
            <td class="py-3 px-4">
              @php
                $badge = match($hotel->status) {
                  'Actif' => 'bg-ok/10 text-ok',
                  'Potentiel' => 'bg-wa/10 text-wa',
                  default => 'bg-ko/10 text-ko',
                };
              @endphp
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                {{ $hotel->status }}
              </span>
            </td>
            <td class="py-3 px-4 text-mu text-xs">
              {{ $hotel->last_purchase_at ? \Carbon\Carbon::parse($hotel->last_purchase_at)->format('d/m/Y') : 'Aucun' }}
            </td>
            <td class="py-3 px-4 text-right">
              <div class="inline-flex items-center gap-2">
                <a href="{{ route('hotels.show', $hotel) }}" class="btn text-xs py-1 px-2.5">Voir</a>
                <a href="{{ route('hotels.edit', $hotel) }}" class="btn text-xs py-1 px-2.5">Modifier</a>
                @can('deactivate hotels')
                  <form method="POST" action="{{ route('hotels.toggle-status', $hotel) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn text-xs py-1 px-2.5 {{ $hotel->isActive() ? 'text-ko hover:border-ko' : 'text-ok hover:border-ok' }}">
                      {{ $hotel->isActive() ? 'Désactiver' : 'Réactiver' }}
                    </button>
                  </form>
                @endcan
                @role('Admin')
                  <form method="POST" action="{{ route('hotels.destroy', $hotel) }}" class="inline" onsubmit="return confirm('Supprimer cet hôtel ?')">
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
            <td colspan="8" class="py-8 px-4 text-center text-mu">Aucun hôtel trouvé pour ces critères.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div>
  {{ $hotels->links() }}
</div>
@endsection
