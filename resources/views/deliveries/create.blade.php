@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouvelle livraison')
@section('page-title', 'Nouvelle livraison')

@section('content')
<div class="max-w-xl bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('deliveries.store') }}" class="space-y-4">
    @csrf
    <div>
      <label for="hotel_id" class="block text-xs font-medium text-mu mb-1">Hôtel *</label>
      <select id="hotel_id" name="hotel_id" class="inp" required>
        <option value="">Sélectionner un hôtel...</option>
        @foreach ($hotels as $hotel)
          <option value="{{ $hotel->id }}" {{ (string) old('hotel_id') === (string) $hotel->id ? 'selected' : '' }}>
            {{ $hotel->name }} ({{ $hotel->city }})
          </option>
        @endforeach
      </select>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="product_id" class="block text-xs font-medium text-mu mb-1">Produit *</label>
        <select id="product_id" name="product_id" class="inp" required>
          <option value="">Sélectionner un produit...</option>
          @foreach ($products as $product)
            <option value="{{ $product->id }}" {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}>
              {{ $product->name }} ({{ $product->reference }})
            </option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="quantity" class="block text-xs font-medium text-mu mb-1">Quantité *</label>
        <input id="quantity" name="quantity" type="number" min="1" class="inp" value="{{ old('quantity', 1) }}" required>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label for="planned_date" class="block text-xs font-medium text-mu mb-1">Date prévue *</label>
        <input id="planned_date" name="planned_date" type="date" class="inp" value="{{ old('planned_date', date('Y-m-d')) }}" required>
      </div>
      <div>
        <label for="assigned_employee_id" class="block text-xs font-medium text-mu mb-1">Livreur assigné</label>
        <select id="assigned_employee_id" name="assigned_employee_id" class="inp">
          <option value="">Non assigné (En attente)</option>
          @foreach ($employees as $emp)
            <option value="{{ $emp->id }}" {{ (string) old('assigned_employee_id') === (string) $emp->id ? 'selected' : '' }}>
              {{ $emp->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div>
      <label for="notes" class="block text-xs font-medium text-mu mb-1">Notes</label>
      <textarea id="notes" name="notes" rows="2" class="inp">{{ old('notes') }}</textarea>
    </div>

    <div class="flex items-center gap-2 pt-2">
      <button type="submit" class="btn btn-p">Créer la livraison</button>
      <a href="{{ route('deliveries.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
