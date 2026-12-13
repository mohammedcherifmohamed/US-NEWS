@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Accès refusé')
@section('page-title', 'Accès refusé')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-sf border border-ln rounded-xl p-6 text-center space-y-4">
  <div class="w-12 h-12 rounded-full bg-ko/10 text-ko flex items-center justify-center mx-auto">
    <i data-lucide="shield-alert" class="w-6 h-6"></i>
  </div>
  <h2 class="text-lg font-semibold text-ink">Accès refusé (403)</h2>
  <p class="text-sm text-mu">Vous n'avez pas les autorisations nécessaires pour accéder à cette page.</p>
  <div>
    <a href="{{ route(auth()->check() ? auth()->user()->homeRoute() : 'login') }}" class="btn btn-p">
      Retour à l'accueil
    </a>
  </div>
</div>
@endsection
