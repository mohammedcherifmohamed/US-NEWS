@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Rôles & Permissions')
@section('page-title', 'Rôles & Permissions')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <p class="text-sm text-mu">Gérez les rôles et les permissions attribuées à chaque rôle.</p>
  <a href="{{ route('roles.create') }}" class="btn btn-p">
    <i data-lucide="plus" class="w-4 h-4"></i>
    <span>Nouveau rôle</span>
  </a>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
  @foreach ($roles as $role)
    <div class="bg-sf border border-ln rounded-xl p-5 flex flex-col justify-between gap-4">
      <div class="space-y-3">
        <div class="flex items-start justify-between gap-2">
          <div>
            <h2 class="font-semibold text-base text-ink">{{ $role->name }}</h2>
            <p class="text-xs text-mu mt-0.5">{{ $roleDescriptions[$role->name] ?? 'Rôle personnalisé.' }}</p>
          </div>
          <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-as text-ac shrink-0">
            {{ $role->users_count }} utilisateur(s)
          </span>
        </div>

        <div class="border-t border-ln pt-3 space-y-2">
          <div class="text-xs font-medium text-mu uppercase">Permissions ({{ $role->permissions->count() }})</div>
          @forelse ($role->permissions as $perm)
            <div class="text-xs">
              <div class="font-medium text-ink">{{ $perm->name }}</div>
              <div class="text-mu">{{ $permDescriptions[$perm->name] ?? '' }}</div>
            </div>
          @empty
            <p class="text-xs text-mu">Aucune permission attribuée.</p>
          @endforelse
        </div>
      </div>

      <div class="pt-2 border-t border-ln">
        <a href="{{ route('roles.edit', $role) }}" class="btn w-full text-xs">
          <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
          <span>Modifier les permissions</span>
        </a>
      </div>
    </div>
  @endforeach
</div>
@endsection
