@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Modifier utilisateur')
@section('page-title', 'Modifier l\'utilisateur')

@section('content')
<div class="grid md:grid-cols-2 gap-6 max-w-4xl">
  <div class="bg-sf border border-ln rounded-xl p-6 space-y-4">
    <h2 class="font-semibold text-base">Informations générales</h2>
    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label for="name" class="block text-xs font-medium text-mu mb-1">Nom complet</label>
        <input id="name" name="name" type="text" class="inp" value="{{ old('name', $user->name) }}" required>
      </div>

      <div>
        <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
        <input id="email" name="email" type="email" class="inp" value="{{ old('email', $user->email) }}" required>
      </div>

      <div>
        <label for="phone" class="block text-xs font-medium text-mu mb-1">Téléphone</label>
        <input id="phone" name="phone" type="text" class="inp" value="{{ old('phone', $user->phone) }}">
      </div>

      <div>
        <label for="role" class="block text-xs font-medium text-mu mb-1">Rôle</label>
        <select id="role" name="role" class="inp" required>
          @foreach ($roles as $role)
            <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>{{ $role }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex items-center gap-2 pt-2">
        <button type="submit" class="btn btn-p">Enregistrer</button>
        <a href="{{ route('users.index') }}" class="btn">Retour</a>
      </div>
    </form>
  </div>

  <div class="bg-sf border border-ln rounded-xl p-6 space-y-4 h-fit">
    <h2 class="font-semibold text-base">Réinitialiser le mot de passe</h2>
    <form method="POST" action="{{ route('users.reset-password', $user) }}" class="space-y-4">
      @csrf
      @method('PATCH')

      <div>
        <label for="password" class="block text-xs font-medium text-mu mb-1">Nouveau mot de passe (min. 8 caractères)</label>
        <input id="password" name="password" type="password" class="inp" minlength="8" required>
      </div>

      <div>
        <label for="password_confirmation" class="block text-xs font-medium text-mu mb-1">Confirmer le mot de passe</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="inp" minlength="8" required>
      </div>

      <button type="submit" class="btn btn-p">Réinitialiser le mot de passe</button>
    </form>
  </div>
</div>
@endsection
