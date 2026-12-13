@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouveau rapport')
@section('page-title', 'Nouveau rapport terrain')

@section('content')
<div class="max-w-2xl bg-sf border border-ln rounded-xl p-6">
  <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
      <label for="delivery_id" class="block text-xs font-medium text-mu mb-1">Livraison concernée *</label>
      <select id="delivery_id" name="delivery_id" class="inp" required onchange="prefillDelivery(this)">
        <option value="">Sélectionner une livraison...</option>
        @foreach ($deliveries as $d)
          <option value="{{ $d->id }}"
                  data-date="{{ $d->planned_date->format('Y-m-d') }}"
                  data-hotel="{{ $d->hotel->name }}"
                  data-qty="{{ $d->quantity }}"
                  {{ (string) old('delivery_id') === (string) $d->id ? 'selected' : '' }}>
            {{ $d->number }} — {{ $d->hotel->name }} ({{ $d->product->name }}, Qté: {{ $d->quantity }})
          </option>
        @endforeach
      </select>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label class="block text-xs font-medium text-mu mb-1">Hôtel</label>
        <input id="hotel_preview" type="text" class="inp bg-bg" value="—" readonly>
      </div>
      <div>
        <label for="report_date" class="block text-xs font-medium text-mu mb-1">Date *</label>
        <input id="report_date" name="report_date" type="date" class="inp" value="{{ old('report_date', date('Y-m-d')) }}" required>
      </div>
      <div>
        <label for="quantity" class="block text-xs font-medium text-mu mb-1">Quantité *</label>
        <input id="quantity" name="quantity" type="number" min="1" class="inp" value="{{ old('quantity', 1) }}" required>
      </div>
    </div>

    <div>
      <label for="client_feedback" class="block text-xs font-medium text-mu mb-1">Retour client *</label>
      <textarea id="client_feedback" name="client_feedback" rows="3" class="inp" required>{{ old('client_feedback') }}</textarea>
    </div>

    <div>
      <label for="observations" class="block text-xs font-medium text-mu mb-1">Observations</label>
      <textarea id="observations" name="observations" rows="3" class="inp">{{ old('observations') }}</textarea>
    </div>

    <div>
      <label for="attachments" class="block text-xs font-medium text-mu mb-1">Pièces jointes (JPG, PNG, PDF — max 5 Mo)</label>
      <input id="attachments" name="attachments[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf" class="text-sm text-mu">
    </div>

    <div class="flex flex-wrap items-center gap-2 pt-2">
      <button type="submit" name="action" value="submit" class="btn btn-p">Soumettre le rapport</button>
      <button type="submit" name="action" value="draft" class="btn">Enregistrer en brouillon</button>
      <a href="{{ route('reports.index') }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
function prefillDelivery(select) {
  const opt = select.options[select.selectedIndex];
  if (!opt || !opt.value) return;
  document.getElementById('hotel_preview').value = opt.dataset.hotel || '—';
  if (opt.dataset.date) document.getElementById('report_date').value = opt.dataset.date;
  if (opt.dataset.qty) document.getElementById('quantity').value = opt.dataset.qty;
}
</script>
@endpush
