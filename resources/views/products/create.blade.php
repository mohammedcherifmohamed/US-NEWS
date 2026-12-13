@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouveau produit')
@section('page-title', 'Nouveau produit')

@section('content')
<div class="max-w-xl bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('products.store') }}" class="space-y-4">
    @csrf
    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="name" class="block text-xs font-medium text-mu mb-1">Nom du produit *</label>
        <input id="name" name="name" type="text" class="inp" value="{{ old('name') }}" required>
      </div>
      <div>
        <label for="reference" class="block text-xs font-medium text-mu mb-1">Référence *</label>
        <input id="reference" name="reference" type="text" class="inp" value="{{ old('reference') }}" required>
      </div>
    </div>

    <div>
      <label for="description" class="block text-xs font-medium text-mu mb-1">Description</label>
      <textarea id="description" name="description" rows="2" class="inp">{{ old('description') }}</textarea>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="available_quantity" class="block text-xs font-medium text-mu mb-1">Quantité disponible *</label>
        <input id="available_quantity" name="available_quantity" type="number" min="0" class="inp" value="{{ old('available_quantity', 0) }}" required>
      </div>
      <div>
        <label for="status" class="block text-xs font-medium text-mu mb-1">Statut *</label>
        <select id="status" name="status" class="inp" required>
          @foreach ($statuses as $st)
            <option value="{{ $st }}" {{ old('status', 'Actif') === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="warranty_info" class="block text-xs font-medium text-mu mb-1">Garantie (optionnel)</label>
        <input id="warranty_info" name="warranty_info" type="text" class="inp" value="{{ old('warranty_info') }}">
      </div>
      <div>
        <label for="maintenance_info" class="block text-xs font-medium text-mu mb-1">Maintenance (optionnel)</label>
        <input id="maintenance_info" name="maintenance_info" type="text" class="inp" value="{{ old('maintenance_info') }}">
      </div>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Ajouter le produit</button>
      <a href="{{ route('products.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
