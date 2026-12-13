@extends('layouts.yasratex')

@section('title', 'YASRA TEX – ' . $delivery->number)
@section('page-title', 'Livraison ' . $delivery->number)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <div class="text-sm text-mu">
    Statut actuel : <span class="font-semibold text-ink">{{ $delivery->status }}</span>
  </div>
  <a href="{{ route('deliveries.index') }}" class="btn">Retour à la liste</a>
</div>

<div class="grid lg:grid-cols-3 gap-4">
  <div class="space-y-4">
    <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
      <h2 class="font-semibold text-base">Détails</h2>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-mu">Hôtel</dt><dd class="text-right font-medium">{{ $delivery->hotel->name }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-mu">Ville / Adresse</dt><dd class="text-right">{{ $delivery->hotel->city }} {{ $delivery->hotel->address ? '— ' . $delivery->hotel->address : '' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-mu">Contact</dt><dd class="text-right">{{ $delivery->hotel->contact_name ?? '—' }} {{ $delivery->hotel->phone ? '(' . $delivery->hotel->phone . ')' : '' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-mu">Produit</dt><dd class="text-right">{{ $delivery->product->name }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-mu">Quantité</dt><dd class="text-right">{{ $delivery->quantity }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-mu">Date prévue</dt><dd class="text-right">{{ $delivery->planned_date->format('d/m/Y') }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-mu">Livreur</dt><dd class="text-right">{{ $delivery->assignedEmployee?->name ?? 'Non assigné' }}</dd></div>
      </dl>
      @if ($delivery->notes)
        <div class="pt-3 border-t border-ln">
          <div class="text-xs font-medium text-mu mb-1">Notes</div>
          <p class="text-sm whitespace-pre-line">{{ $delivery->notes }}</p>
        </div>
      @endif
    </div>

    @can('reschedule deliveries')
      <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
        <h2 class="font-semibold text-base">Replanifier / Réassigner</h2>
        <form method="POST" action="{{ route('deliveries.reschedule', $delivery) }}" class="space-y-3">
          @csrf
          @method('PATCH')
          <div>
            <label for="planned_date" class="block text-xs font-medium text-mu mb-1">Date prévue</label>
            <input id="planned_date" name="planned_date" type="date" class="inp" value="{{ $delivery->planned_date->format('Y-m-d') }}" required>
          </div>
          <div>
            <label for="assigned_employee_id" class="block text-xs font-medium text-mu mb-1">Livreur</label>
            <select id="assigned_employee_id" name="assigned_employee_id" class="inp">
              <option value="">Non assigné</option>
              @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" {{ (string) $delivery->assigned_employee_id === (string) $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn w-full">Enregistrer</button>
        </form>
      </div>
    @endcan
  </div>

  <div class="lg:col-span-2 space-y-4">
    <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
      <h2 class="font-semibold text-base">Mettre à jour le statut</h2>
      <form method="POST" action="{{ route('deliveries.status', $delivery) }}" class="space-y-3">
        @csrf
        @method('PATCH')
        <div class="grid sm:grid-cols-2 gap-3">
          <div>
            <label for="status" class="block text-xs font-medium text-mu mb-1">Nouveau statut</label>
            <select id="status" name="status" class="inp" required>
              @foreach ($statuses as $st)
                <option value="{{ $st }}" {{ $delivery->status === $st ? 'selected' : '' }}>{{ $st }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="note" class="block text-xs font-medium text-mu mb-1">Note (obligatoire si Échec)</label>
            <input id="note" name="note" type="text" class="inp" placeholder="Raison ou commentaire...">
          </div>
        </div>
        <button type="submit" class="btn btn-p">Mettre à jour le statut</button>
      </form>
    </div>

    <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
      <h2 class="font-semibold text-base">Preuves de livraison (JPG, PNG, PDF — max 5 Mo)</h2>
      <form method="POST" action="{{ route('deliveries.proof', $delivery) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
        @csrf
        <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required class="text-sm text-mu">
        <button type="submit" class="btn btn-p">Téléverser</button>
      </form>

      @if ($delivery->proofs->isNotEmpty())
        <div class="divide-y divide-ln border-t border-ln pt-2">
          @foreach ($delivery->proofs as $proof)
            <div class="py-2 flex items-center justify-between gap-2 text-sm">
              <div>
                <a href="{{ asset('storage/' . $proof->file_path) }}" target="_blank" class="text-ac hover:underline font-medium">
                  {{ $proof->original_name }}
                </a>
                <span class="text-xs text-mu ml-2">({{ number_format($proof->file_size / 1024, 0) }} Ko — {{ $proof->uploader?->name ?? 'Utilisateur' }})</span>
              </div>
              <span class="text-xs text-mu">{{ $proof->created_at->format('d/m/Y H:i') }}</span>
            </div>
          @endforeach
        </div>
      @else
        <p class="text-xs text-mu">Aucune preuve téléversée.</p>
      @endif
    </div>

    <div class="bg-sf border border-ln rounded-xl overflow-hidden">
      <div class="px-5 py-3 border-b border-ln font-semibold text-base">Historique de la livraison</div>
      <div class="divide-y divide-ln text-sm">
        @forelse ($delivery->histories as $h)
          <div class="px-5 py-3 flex items-start justify-between gap-3">
            <div>
              <span class="font-medium">{{ $h->user?->name ?? 'Système' }}</span>
              <span class="text-mu">
                @if ($h->action === 'created') a créé la livraison ({{ $h->to_value }})
                @elseif ($h->action === 'status_change') a changé le statut : <b>{{ $h->from_value }}</b> → <b>{{ $h->to_value }}</b>
                @elseif ($h->action === 'reschedule') a replanifié : <b>{{ $h->from_value }}</b> → <b>{{ $h->to_value }}</b>
                @elseif ($h->action === 'reassign') a réassigné : <b>{{ $h->from_value }}</b> → <b>{{ $h->to_value }}</b>
                @endif
              </span>
              @if ($h->note)
                <div class="text-xs text-mu mt-0.5">Note : {{ $h->note }}</div>
              @endif
            </div>
            <span class="text-xs text-mu shrink-0">{{ $h->created_at->format('d/m/Y H:i') }}</span>
          </div>
        @empty
          <div class="px-5 py-4 text-center text-mu">Aucun historique.</div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
