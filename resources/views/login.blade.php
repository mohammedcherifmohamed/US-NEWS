@extends('layouts.yasratex-auth')

@section('title', 'YASRA TEX – Connexion')

@section('content')
<div class="w-full max-w-md bg-sf border border-ln rounded-xl p-6 shadow-sm">
  <div class="flex items-center gap-2.5 mb-6">
    <span class="w-10 h-10 rounded-lg bg-white ring-1 ring-ln flex items-center justify-center overflow-hidden shrink-0 p-0.5">
      <img src="{{ asset('logo.png') }}" alt="YASRA TEX" class="w-full h-full object-contain">
    </span>
    <div>
      <h1 class="font-semibold text-lg leading-tight">YASRA TEX</h1>
      <p class="text-xs text-mu">Connexion à votre espace</p>
    </div>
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

  <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
    @csrf
    <div>
      <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
      <input id="email" name="email" type="email" class="inp" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nom@yasratex.dz">
    </div>
    <div>
      <label for="password" class="block text-xs font-medium text-mu mb-1">Mot de passe</label>
      <input id="password" name="password" type="password" class="inp" required autocomplete="current-password" placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-p w-full">Se connecter</button>
    <div class="text-center pt-1">
      <a href="{{ route('password.request') }}" class="text-xs text-ac hover:underline">Mot de passe oublié ?</a>
    </div>
  </form>
</div>
@endsection
