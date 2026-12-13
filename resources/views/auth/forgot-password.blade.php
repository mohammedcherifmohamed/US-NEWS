@extends('layouts.yasratex-auth')

@section('title', 'YASRA TEX – Mot de passe oublié')

@section('content')
<div class="w-full max-w-md bg-sf border border-ln rounded-xl p-6 shadow-sm">
  <div class="mb-5">
    <h1 class="font-semibold text-lg">Mot de passe oublié</h1>
    <p class="text-xs text-mu mt-1">Saisissez votre adresse email pour recevoir un lien de réinitialisation.</p>
  </div>

  @if (session('status'))
    <div class="mb-4 p-3 rounded-lg border border-ok/30 bg-ok/10 text-ok text-sm">
      {{ session('status') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="mb-4 p-3 rounded-lg border border-ko/30 bg-ko/10 text-ko text-sm">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    <div>
      <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
      <input id="email" name="email" type="email" class="inp" value="{{ old('email') }}" required autofocus>
    </div>
    <button type="submit" class="btn btn-p w-full">Envoyer le lien</button>
  </form>

  <div class="mt-4 text-center">
    <a href="{{ route('login') }}" class="text-xs text-ac hover:underline">Retour à la connexion</a>
  </div>
</div>
@endsection
