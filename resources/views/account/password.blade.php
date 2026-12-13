@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Changer mon mot de passe')
@section('page-title', 'Changer mon mot de passe')

@section('content')
<div class="max-w-md bg-sf border border-ln rounded-xl p-6 space-y-4">
  <form method="POST" action="{{ route('account.password.update') }}" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
      <label for="current_password" class="block text-xs font-medium text-mu mb-1">Mot de passe actuel</label>
      <input id="current_password" name="current_password" type="password" class="inp" required>
    </div>

    <div>
      <label for="password" class="block text-xs font-medium text-mu mb-1">Nouveau mot de passe (min. 8 caractères)</label>
      <input id="password" name="password" type="password" class="inp" minlength="8" required>
    </div>

    <div>
      <label for="password_confirmation" class="block text-xs font-medium text-mu mb-1">Confirmer le nouveau mot de passe</label>
      <input id="password_confirmation" name="password_confirmation" type="password" class="inp" minlength="8" required>
    </div>

    <button type="submit" class="btn btn-p">Mettre à jour</button>
  </form>
</div>
@endsection
