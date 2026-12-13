@extends('layouts.yasratex-auth')

@section('title', 'YASRA TEX – Définir le mot de passe')

@section('content')
<div class="w-full max-w-md bg-sf border border-ln rounded-xl p-6 shadow-sm">
  <div class="mb-5">
    <h1 class="font-semibold text-lg">Définir votre mot de passe</h1>
    <p class="text-xs text-mu mt-1">Choisissez un mot de passe d'au moins 8 caractères.</p>
  </div>

  @if ($errors->any())
    <div class="mb-4 p-3 rounded-lg border border-ko/30 bg-ko/10 text-ko text-sm">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div>
      <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
      <input id="email" name="email" type="email" class="inp" value="{{ old('email', $email) }}" required>
    </div>

    <div>
      <label for="password" class="block text-xs font-medium text-mu mb-1">Nouveau mot de passe (min. 8 caractères)</label>
      <input id="password" name="password" type="password" class="inp" minlength="8" required autofocus>
    </div>

    <div>
      <label for="password_confirmation" class="block text-xs font-medium text-mu mb-1">Confirmer le mot de passe</label>
      <input id="password_confirmation" name="password_confirmation" type="password" class="inp" minlength="8" required>
    </div>

    <button type="submit" class="btn btn-p w-full">Enregistrer le mot de passe</button>
  </form>
</div>
@endsection
