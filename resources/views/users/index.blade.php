@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Utilisateurs')
@section('page-title', 'Utilisateurs')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <p class="text-sm text-mu">Gestion des comptes et des rôles</p>
  <a href="{{ route('users.create') }}" class="btn btn-p">
    <i data-lucide="user-plus" class="w-4 h-4"></i>
    <span>Nouvel utilisateur</span>
  </a>
</div>

<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">Nom</th>
          <th class="py-3 px-4 font-medium">Email</th>
          <th class="py-3 px-4 font-medium">Téléphone</th>
          <th class="py-3 px-4 font-medium">Rôle</th>
          <th class="py-3 px-4 font-medium">Statut</th>
          <th class="py-3 px-4 font-medium">Dernière connexion</th>
          <th class="py-3 px-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($users as $u)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-medium text-ink">{{ $u->name }}</td>
            <td class="py-3 px-4 text-mu">{{ $u->email }}</td>
            <td class="py-3 px-4 text-mu">{{ $u->phone ?? '—' }}</td>
            <td class="py-3 px-4">
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-as text-ac">
                {{ $u->role }}
              </span>
            </td>
            <td class="py-3 px-4">
              @if ($u->isActive())
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-ok/10 text-ok">Actif</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-ko/10 text-ko">Inactif</span>
              @endif
            </td>
            <td class="py-3 px-4 text-mu text-xs">
              {{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : 'Jamais' }}
            </td>
            <td class="py-3 px-4 text-right">
              <div class="inline-flex items-center gap-2">
                <a href="{{ route('users.edit', $u) }}" class="btn text-xs py-1 px-2.5">
                  <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                  <span>Modifier</span>
                </a>
                @if ($u->id !== auth()->id())
                  <form method="POST" action="{{ route('users.toggle-status', $u) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn text-xs py-1 px-2.5 {{ $u->isActive() ? 'text-ko hover:border-ko' : 'text-ok hover:border-ok' }}">
                      {{ $u->isActive() ? 'Désactiver' : 'Réactiver' }}
                    </button>
                  </form>
                  <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn text-xs py-1 px-2.5 text-ko hover:border-ko">Supprimer</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="py-6 px-4 text-center text-mu">Aucun utilisateur trouvé.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
