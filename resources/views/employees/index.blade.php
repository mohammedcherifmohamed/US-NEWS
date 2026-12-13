@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Employés (Livreurs)')
@section('page-title', 'Employés (Livreurs)')

@section('content')
<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">Nom</th>
          <th class="py-3 px-4 font-medium">Email</th>
          <th class="py-3 px-4 font-medium">Téléphone</th>
          <th class="py-3 px-4 font-medium">Statut</th>
          <th class="py-3 px-4 font-medium">Livraisons</th>
          <th class="py-3 px-4 font-medium">Livrées</th>
          <th class="py-3 px-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($employees as $emp)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-medium">
              <a href="{{ route('employees.show', $emp) }}" class="text-ac hover:underline">{{ $emp->name }}</a>
            </td>
            <td class="py-3 px-4 text-mu">{{ $emp->email }}</td>
            <td class="py-3 px-4 text-mu">{{ $emp->phone ?? '—' }}</td>
            <td class="py-3 px-4">
              @if ($emp->isActive())
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-ok/10 text-ok">Actif</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-ko/10 text-ko">Inactif</span>
              @endif
            </td>
            <td class="py-3 px-4">{{ $emp->deliveries_count }}</td>
            <td class="py-3 px-4 text-ok font-medium">{{ $emp->delivered_count }}</td>
            <td class="py-3 px-4 text-right">
              <div class="inline-flex items-center gap-2">
                <a href="{{ route('employees.show', $emp) }}" class="btn text-xs py-1 px-2.5">Historique</a>
                @role('Admin')
                  <form method="POST" action="{{ route('employees.destroy', $emp) }}" class="inline" onsubmit="return confirm('Supprimer cet employé ?')">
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
            <td colspan="7" class="py-8 px-4 text-center text-mu">Aucun livreur trouvé.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
