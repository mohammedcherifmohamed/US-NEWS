@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouvel utilisateur')
@section('page-title', 'Nouvel utilisateur')

@section('content')
<div class="max-w-xl bg-sf border border-ln rounded-xl p-6 space-y-5">
  <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
    @csrf
    <div>
      <label for="name" class="block text-xs font-medium text-mu mb-1">Nom complet</label>
      <input id="name" name="name" type="text" class="inp" value="{{ old('name') }}" required>
    </div>

    <div>
      <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
      <input id="email" name="email" type="email" class="inp" value="{{ old('email') }}" required>
    </div>

    <div>
      <label for="phone" class="block text-xs font-medium text-mu mb-1">Téléphone</label>
      <input id="phone" name="phone" type="text" class="inp" value="{{ old('phone') }}">
    </div>

    <div>
      <label for="role" class="block text-xs font-medium text-mu mb-1">Rôle</label>
      <select id="role" name="role" class="inp" required>
        @foreach ($roles as $role)
          <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ $role }}</option>
        @endforeach
      </select>
    </div>

    <div class="pt-1 space-y-2">
      <span class="block text-xs font-medium text-mu">Configuration du mot de passe</span>
      <label class="flex items-center gap-2 text-sm cursor-pointer">
        <input type="radio" name="setup_mode" value="invite" {{ old('setup_mode', 'invite') === 'invite' ? 'checked' : '' }} onchange="togglePasswordFields(false)">
        <span>Envoyer un email d'invitation pour définir le mot de passe</span>
      </label>
      <label class="flex items-center gap-2 text-sm cursor-pointer">
        <input type="radio" name="setup_mode" value="password" {{ old('setup_mode') === 'password' ? 'checked' : '' }} onchange="togglePasswordFields(true)">
        <span>Définir un mot de passe initial maintenant</span>
      </label>
    </div>

    <div id="password-fields" class="space-y-4 {{ old('setup_mode', 'invite') === 'password' ? '' : 'hidden' }}">
      <div>
        <label for="password" class="block text-xs font-medium text-mu mb-1">Mot de passe initial (min. 8 caractères)</label>
        <input id="password" name="password" type="password" class="inp" minlength="8">
      </div>

      <div>
        <label for="password_confirmation" class="block text-xs font-medium text-mu mb-1">Confirmer le mot de passe</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="inp" minlength="8">
      </div>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Créer l'utilisateur</button>
      <a href="{{ route('users.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
function togglePasswordFields(show) {
  const box = document.getElementById('password-fields');
  const p1 = document.getElementById('password');
  const p2 = document.getElementById('password_confirmation');
  box.classList.toggle('hidden', !show);
  p1.required = show;
  p2.required = show;
}
</script>
@endpush
