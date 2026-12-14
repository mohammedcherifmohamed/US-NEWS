@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Permissions : ' . $role->name)
@section('page-title', 'Permissions du rôle : ' . $role->name)

@section('content')
<div class="max-w-3xl bg-sf border border-ln rounded-xl p-6 space-y-4">
  <p class="text-sm text-mu">{{ $roleDescriptions[$role->name] ?? 'Rôle personnalisé.' }}</p>

  <form method="POST" action="{{ route('roles.update', $role) }}" class="space-y-5">
    @csrf
    @method('PUT')

    <div class="grid md:grid-cols-2 gap-3">
      @foreach ($permissions as $perm)
        @php
          $checked = in_array($perm->name, old('permissions', $rolePermissions), true);
          $locked = $role->name === 'Admin' && $perm->name === 'manage users';
        @endphp
        <label class="flex items-start gap-2.5 p-3 rounded-lg border border-ln hover:border-ac cursor-pointer">
          <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                 class="mt-0.5"
                 {{ $checked ? 'checked' : '' }}
                 {{ $locked ? 'disabled' : '' }}>
          @if ($locked)
            <input type="hidden" name="permissions[]" value="manage users">
          @endif
          <div>
            <div class="text-sm font-medium text-ink">{{ $perm->name }}</div>
            <div class="text-xs text-mu">{{ $permDescriptions[$perm->name] ?? '' }}</div>
          </div>
        </label>
      @endforeach
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Enregistrer les permissions</button>
      <a href="{{ route('roles.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
