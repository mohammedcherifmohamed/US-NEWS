@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Modifier ' . $hotel->name)
@section('page-title', 'Modifier l\'hôtel')

@section('content')
<div class="max-w-2xl bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('hotels.update', $hotel) }}" class="space-y-4">
    @csrf
    @method('PUT')
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="name" class="block text-xs font-medium text-mu mb-1">Nom de l'hôtel *</label>
        <input id="name" name="name" type="text" class="inp" value="{{ old('name', $hotel->name) }}" required>
      </div>
      <div>
        <label for="city" class="block text-xs font-medium text-mu mb-1">Ville *</label>
        <input id="city" name="city" type="text" class="inp" value="{{ old('city', $hotel->city) }}" required>
      </div>
    </div>

    <div>
      <label for="address" class="block text-xs font-medium text-mu mb-1">Adresse</label>
      <input id="address" name="address" type="text" class="inp" value="{{ old('address', $hotel->address) }}">
    </div>

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label for="category" class="block text-xs font-medium text-mu mb-1">Catégorie *</label>
        <select id="category" name="category" class="inp" required>
          @foreach ([3, 4, 5] as $cat)
            <option value="{{ $cat }}" {{ (int) old('category', $hotel->category) === $cat ? 'selected' : '' }}>{{ $cat }} étoiles</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="status" class="block text-xs font-medium text-mu mb-1">Statut *</label>
        <select id="status" name="status" class="inp" required>
          @foreach ($statuses as $st)
            <option value="{{ $st }}" {{ old('status', $hotel->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="assigned_agent_id" class="block text-xs font-medium text-mu mb-1">Agent assigné</label>
        <select id="assigned_agent_id" name="assigned_agent_id" class="inp">
          <option value="">Non assigné</option>
          @foreach ($agents as $agent)
            <option value="{{ $agent->id }}" {{ (string) old('assigned_agent_id', $hotel->assigned_agent_id) === (string) $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label for="contact_name" class="block text-xs font-medium text-mu mb-1">Nom du contact</label>
        <input id="contact_name" name="contact_name" type="text" class="inp" value="{{ old('contact_name', $hotel->contact_name) }}">
      </div>
      <div>
        <label for="phone" class="block text-xs font-medium text-mu mb-1">Téléphone</label>
        <input id="phone" name="phone" type="text" class="inp" value="{{ old('phone', $hotel->phone) }}">
      </div>
      <div>
        <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
        <input id="email" name="email" type="email" class="inp" value="{{ old('email', $hotel->email) }}">
      </div>
    </div>

    <div>
      <label for="notes" class="block text-xs font-medium text-mu mb-1">Notes internes</label>
      <textarea id="notes" name="notes" rows="3" class="inp">{{ old('notes', $hotel->notes) }}</textarea>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Mettre à jour</button>
      <a href="{{ route('hotels.show', $hotel) }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
