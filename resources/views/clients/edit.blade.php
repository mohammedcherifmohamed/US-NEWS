@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Modifier ' . $client->name)
@section('page-title', 'Modifier le client')

@section('content')
<div class="max-w-2xl bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('clients.update', $client) }}" class="space-y-4">
    @csrf
    @method('PUT')
    <div class="grid md:grid-cols-3 gap-4">
      <div class="md:col-span-2">
        <label for="name" class="block text-xs font-medium text-mu mb-1">Nom du client / établissement *</label>
        <input id="name" name="name" type="text" class="inp" value="{{ old('name', $client->name) }}" required>
      </div>
      <div>
        <label for="client_type" class="block text-xs font-medium text-mu mb-1">Type *</label>
        <select id="client_type" name="client_type" class="inp" required>
          @foreach ($types as $t)
            <option value="{{ $t }}" {{ old('client_type', $client->client_type) === $t ? 'selected' : '' }}>{{ $t }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="city" class="block text-xs font-medium text-mu mb-1">Ville *</label>
        <input id="city" name="city" type="text" class="inp" value="{{ old('city', $client->city) }}" required>
      </div>
      <div>
        <label for="address" class="block text-xs font-medium text-mu mb-1">Adresse</label>
        <input id="address" name="address" type="text" class="inp" value="{{ old('address', $client->address) }}">
      </div>
    </div>

    <div class="p-4 rounded-lg bg-bg border border-ln space-y-3">
      <div class="text-xs font-semibold text-mu uppercase">Détails établissement (si Hôtel)</div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label for="stars" class="block text-xs font-medium text-mu mb-1">Nombre d'étoiles</label>
          <select id="stars" name="stars" class="inp">
            <option value="">Non précisé</option>
            @foreach ([1, 2, 3, 4, 5] as $s)
              <option value="{{ $s }}" {{ (string) old('stars', $client->stars) === (string) $s ? 'selected' : '' }}>{{ $s }} étoile(s)</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="rooms_count" class="block text-xs font-medium text-mu mb-1">Nombre de chambres</label>
          <input id="rooms_count" name="rooms_count" type="number" min="1" class="inp" value="{{ old('rooms_count', $client->rooms_count) }}">
        </div>
      </div>

      <div class="flex flex-wrap gap-5 pt-1">
        <label class="flex items-center gap-2 text-sm cursor-pointer">
          <input type="checkbox" name="has_pool" value="1" {{ old('has_pool', $client->has_pool) ? 'checked' : '' }}>
          <span>Piscine</span>
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer">
          <input type="checkbox" name="has_restaurant" value="1" {{ old('has_restaurant', $client->has_restaurant) ? 'checked' : '' }}>
          <span>Restaurant</span>
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer">
          <input type="checkbox" name="has_event_hall" value="1" {{ old('has_event_hall', $client->has_event_hall) ? 'checked' : '' }}>
          <span>Salle des fêtes</span>
        </label>
      </div>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label for="contact_name" class="block text-xs font-medium text-mu mb-1">Qui a contacté / Contact</label>
        <input id="contact_name" name="contact_name" type="text" class="inp" value="{{ old('contact_name', $client->contact_name) }}">
      </div>
      <div>
        <label for="phone" class="block text-xs font-medium text-mu mb-1">Numéro de téléphone</label>
        <input id="phone" name="phone" type="text" class="inp" value="{{ old('phone', $client->phone) }}">
      </div>
      <div>
        <label for="email" class="block text-xs font-medium text-mu mb-1">Email</label>
        <input id="email" name="email" type="email" class="inp" value="{{ old('email', $client->email) }}">
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="status" class="block text-xs font-medium text-mu mb-1">Statut *</label>
        <select id="status" name="status" class="inp" required>
          @foreach ($statuses as $st)
            <option value="{{ $st }}" {{ old('status', $client->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="assigned_agent_id" class="block text-xs font-medium text-mu mb-1">Agent assigné</label>
        <select id="assigned_agent_id" name="assigned_agent_id" class="inp">
          <option value="">Non assigné</option>
          @foreach ($agents as $agent)
            <option value="{{ $agent->id }}" {{ (string) old('assigned_agent_id', $client->assigned_agent_id) === (string) $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div>
      <label for="notes" class="block text-xs font-medium text-mu mb-1">Notes internes</label>
      <textarea id="notes" name="notes" rows="3" class="inp">{{ old('notes', $client->notes) }}</textarea>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Mettre à jour</button>
      <a href="{{ route('clients.show', $client) }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
