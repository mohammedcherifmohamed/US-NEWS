@extends('layouts.yasratex')

@section('title', 'YASRA TEX – ' . $hotel->name)
@section('page-title', $hotel->name)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <div class="flex items-center gap-2 text-sm text-mu">
    <span>{{ $hotel->city }}</span>
    <span>•</span>
    <span>{{ $hotel->category }} ★</span>
    <span>•</span>
    <span class="font-medium text-ink">{{ $hotel->status }}</span>
  </div>
  <div class="flex items-center gap-2">
    <a href="{{ route('hotels.edit', $hotel) }}" class="btn">Modifier</a>
    <a href="{{ route('hotels.index') }}" class="btn">Retour à la liste</a>
  </div>
</div>

<div class="grid lg:grid-cols-3 gap-4">
  <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
    <h2 class="font-semibold text-base">Informations</h2>
    <dl class="space-y-2 text-sm">
      <div class="flex justify-between gap-2"><dt class="text-mu">Adresse</dt><dd class="text-right">{{ $hotel->address ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Contact</dt><dd class="text-right">{{ $hotel->contact_name ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Téléphone</dt><dd class="text-right">{{ $hotel->phone ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Email</dt><dd class="text-right">{{ $hotel->email ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Agent assigné</dt><dd class="text-right">{{ $hotel->assignedAgent?->name ?? '—' }}</dd></div>
    </dl>
    @if ($hotel->notes)
      <div class="pt-3 border-t border-ln">
        <div class="text-xs font-medium text-mu mb-1">Notes internes</div>
        <p class="text-sm whitespace-pre-line">{{ $hotel->notes }}</p>
      </div>
    @endif

    <div class="pt-3 border-t border-ln space-y-2">
      <div class="text-xs font-medium text-mu">Rappel de relance</div>
      <form method="POST" action="{{ route('hotels.reminders.store', $hotel) }}" class="space-y-2">
        @csrf
        <input type="date" name="remind_at" class="inp text-xs" value="{{ date('Y-m-d') }}" required>
        <input type="text" name="note" class="inp text-xs" placeholder="Note de relance..." required>
        <button type="submit" class="btn w-full text-xs">Planifier un rappel</button>
      </form>
      @if ($hotel->reminders->where('is_done', false)->isNotEmpty())
        <div class="divide-y divide-ln pt-1">
          @foreach ($hotel->reminders->where('is_done', false) as $rem)
            <div class="py-1.5 flex items-center justify-between gap-2 text-xs">
              <div>
                <div class="font-medium">{{ $rem->remind_at->format('d/m/Y') }}</div>
                <div class="text-mu">{{ $rem->note }}</div>
              </div>
              <form method="POST" action="{{ route('reminders.done', $rem) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn text-[11px] py-0.5 px-2">Fait</button>
              </form>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  <div class="lg:col-span-2 space-y-4">
    <div class="grid grid-cols-3 gap-3">
      <div class="bg-sf border border-ln rounded-xl p-4">
        <div class="text-xs text-mu">Total achats</div>
        <div class="text-xl font-semibold mt-1">{{ $totalPurchases }}</div>
      </div>
      <div class="bg-sf border border-ln rounded-xl p-4">
        <div class="text-xs text-mu">Premier achat</div>
        <div class="text-sm font-semibold mt-2">{{ $firstPurchaseDate ? $firstPurchaseDate->format('d/m/Y') : '—' }}</div>
      </div>
      <div class="bg-sf border border-ln rounded-xl p-4">
        <div class="text-xs text-mu">Dernier achat</div>
        <div class="text-sm font-semibold mt-2">{{ $lastPurchaseDate ? $lastPurchaseDate->format('d/m/Y') : '—' }}</div>
      </div>
    </div>

    <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
      <h2 class="font-semibold text-base">Ajouter un achat (manuel)</h2>
      <form method="POST" action="{{ route('hotels.purchases.store', $hotel) }}" class="grid sm:grid-cols-4 gap-3 items-end">
        @csrf
        <div class="sm:col-span-2">
          <label for="product_id" class="block text-xs font-medium text-mu mb-1">Produit</label>
          <select id="product_id" name="product_id" class="inp" required>
            <option value="">Sélectionner...</option>
            @foreach ($products as $product)
              <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->reference }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="purchased_at" class="block text-xs font-medium text-mu mb-1">Date</label>
          <input id="purchased_at" name="purchased_at" type="date" class="inp" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="flex gap-2">
          <div class="flex-1">
            <label for="quantity" class="block text-xs font-medium text-mu mb-1">Qté</label>
            <input id="quantity" name="quantity" type="number" min="1" value="1" class="inp" required>
          </div>
          <button type="submit" class="btn btn-p self-end">Ajouter</button>
        </div>
      </form>
    </div>

    <div class="bg-sf border border-ln rounded-xl overflow-hidden">
      <div class="px-5 py-3 border-b border-ln font-semibold text-base">Historique des achats</div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
              <th class="py-2.5 px-4 font-medium">Date</th>
              <th class="py-2.5 px-4 font-medium">Produit</th>
              <th class="py-2.5 px-4 font-medium text-right">Quantité</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-ln text-sm">
            @forelse ($hotel->purchases as $purchase)
              <tr>
                <td class="py-2.5 px-4 text-mu">{{ $purchase->purchased_at->format('d/m/Y') }}</td>
                <td class="py-2.5 px-4 font-medium">{{ $purchase->product->name }} <span class="text-xs text-mu">({{ $purchase->product->reference }})</span></td>
                <td class="py-2.5 px-4 text-right">{{ $purchase->quantity }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="py-6 px-4 text-center text-mu">Aucun achat enregistré pour cet hôtel.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
