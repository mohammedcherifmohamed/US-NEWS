@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouveau rôle')
@section('page-title', 'Nouveau rôle')

@section('content')
<div class="max-w-3xl bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('roles.store') }}" class="space-y-5">
    @csrf
    <div>
      <label for="name" class="block text-xs font-medium text-mu mb-1">Nom du rôle *</label>
      <input id="name" name="name" type="text" class="inp max-w-sm" value="{{ old('name') }}" placeholder="Ex: Superviseur" required>
    </div>

    <div class="space-y-2">
      <div class="text-xs font-medium text-mu uppercase">Permissions à attribuer</div>
      <div class="grid md:grid-cols-2 gap-3">
        @foreach ($permissions as $perm)
          <label class="flex items-start gap-2.5 p-3 rounded-lg border border-ln hover:border-ac cursor-pointer">
            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                   class="mt-0.5"
                   {{ in_array($perm->name, old('permissions', []), true) ? 'checked' : '' }}>
            <div>
              <div class="text-sm font-medium text-ink">{{ $perm->name }}</div>
              <div class="text-xs text-mu">{{ $permDescriptions[$perm->name] ?? '' }}</div>
            </div>
          </label>
        @endforeach
      </div>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Créer le rôle</button>
      <a href="{{ route('roles.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
