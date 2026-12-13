@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouvelle facture')
@section('page-title', 'Nouvelle facture')

@section('content')
<div class="max-w-md bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('invoices.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
      <label for="code" class="block text-xs font-medium text-mu mb-1">Code facture *</label>
      <input id="code" name="code" type="text" class="inp" value="{{ old('code') }}" placeholder="INV-2026-0001" required>
    </div>

    <div>
      <label for="hotel_id" class="block text-xs font-medium text-mu mb-1">Hôtel (optionnel)</label>
      <select id="hotel_id" name="hotel_id" class="inp">
        <option value="">Aucun</option>
        @foreach ($hotels as $h)
          <option value="{{ $h->id }}" {{ (string) old('hotel_id') === (string) $h->id ? 'selected' : '' }}>{{ $h->name }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label for="attachment" class="block text-xs font-medium text-mu mb-1">Pièce jointe (PDF, JPG, PNG — optionnel)</label>
      <input id="attachment" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png" class="text-sm text-mu">
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Enregistrer</button>
      <a href="{{ route('invoices.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
