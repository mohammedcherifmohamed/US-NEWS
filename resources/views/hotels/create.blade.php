@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouvel hôtel')
@section('page-title', 'Nouvel hôtel')

@section('content')
<div class="max-w-2xl bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('hotels.store') }}" class="space-y-4">
    @csrf
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="name" class="block text-xs font-medium text-mu mb-1">Nom de l'hôtel *</label>
        <input id="name" name="name" type="text" class="inp" value="{{ old('name') }}" required>
      </div>
      <div>
        <label for="city" class="block text-xs font-medium text-mu mb-1">Ville *</label>
        <input id="city" name="city" type="text" class="inp" value="{{ old('city') }}" required>
      </div>
    </div>

    <div>
      <label for="address" class="block text-xs font-medium text-mu mb-1">Adresse</label>
      <input id="address" name="address" type="text" class="inp" value="{{ old('address') }}">
    </div>

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label for="category" class="block text-xs font-medium text-mu mb-1">Catégorie *</label>
        <select id="category" name="category" class="inp" required>
          @foreach ([3, 4, 5] as $cat)
            <option value="{{ $cat }}" {{ (int) old('category', 3) === $cat ? 'selected' : '' }}>{{ $cat }} étoiles</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="status" class="block text-xs font-medium text-mu mb-1">Statut *</label>
        <select id="status" name="status" class="inp" required>
          @foreach ($statuses as $st)
            <option value="{{ $st }}" {{ old('status', 'Actif') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="assigned_agent_id" class="block text-xs font-medium text-mu mb-1">Agent assigné</label>
        <select id="assigned_agent_id" name="assigned_agent_id" class="inp">
          <option value="">Non assigné</option>
          @foreach ($agents as $agent)
            <option value="{{ $agent->id }}" {{ (string) old('assigned_agent_id', auth()->id()) === (string) $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label for="contact_name" class="block text-xs font-medium text-mu mb-1">Nom du contact</label>
        <input id="contact_name" name="contact_name" type="text" class="inp" value="{{ old('contact_name') }}">
      </div>
      <div>
        <label for="phone" class="block text-xs font-medium text-mu mb-1">Téléphone</label>
        <input id="phone" name="phone" type="text" class="inp" value="{{ old('phone') }}">
      </div>
      <div>
        <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
        <input id="email" name="email" type="email" class="inp" value="{{ old('email') }}">
      </div>
    </div>

    <div>
      <label for="notes" class="block text-xs font-medium text-mu mb-1">Notes internes</label>
      <textarea id="notes" name="notes" rows="3" class="inp">{{ old('notes') }}</textarea>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Enregistrer l'hôtel</button>
      <a href="{{ route('hotels.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
