@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Nouveau rapport')
@section('page-title', 'Nouveau rapport terrain')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 bg-sf border border-ln rounded-xl p-6 space-y-5">
    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="space-y-5">
      @csrf
      <div class="grid md:grid-cols-3 gap-4">
        <div>
          <label for="client_id" class="block text-xs font-medium text-mu mb-1">Client *</label>
          <select id="client_id" name="client_id" class="inp" required>
            <option value="">Sélectionner un client...</option>
            @foreach ($clients as $c)
              <option value="{{ $c->id }}" {{ (string) old('client_id') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->city }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="report_date" class="block text-xs font-medium text-mu mb-1">Date du rapport *</label>
          <input id="report_date" name="report_date" type="date" class="inp" value="{{ old('report_date', date('Y-m-d')) }}" required>
        </div>
        <div>
          <label for="title" class="block text-xs font-medium text-mu mb-1">Titre / Résumé</label>
          <input id="title" name="title" type="text" class="inp" value="{{ old('title') }}" placeholder="Ex: Visite commerciale">
        </div>
      </div>

      <div>
        <label for="notes" class="block text-xs font-medium text-mu mb-1">Rédaction libre / Notes générales</label>
        <textarea id="notes" name="notes" rows="5" class="inp" placeholder="Écrivez librement les détails de votre journée...">{{ old('notes') }}</textarea>
      </div>

      <div class="border-t border-ln pt-4 space-y-3">
        <div class="flex items-center justify-between">
          <h2 class="font-semibold text-base">Rendez-vous (RDV)</h2>
          <button type="button" onclick="addMeetingBlock()" class="btn text-xs">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            <span>Ajouter un RDV</span>
          </button>
        </div>

        <div id="meetings-container" class="space-y-4"></div>
      </div>

      <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-ln">
        <button type="submit" name="action" value="submit" class="btn btn-p">Soumettre le rapport</button>
        <button type="submit" name="action" value="draft" class="btn">Enregistrer en brouillon</button>
        <a href="{{ route('reports.index') }}" class="btn">Annuler</a>
      </div>
    </form>
  </div>

  <div class="bg-sf border border-ln rounded-xl p-5 h-fit space-y-3">
    <h2 class="font-semibold text-base flex items-center gap-2">
      <i data-lucide="calendar" class="w-4 h-4 text-ac"></i>
      <span>Calendrier de mes RDV</span>
    </h2>
    <div class="divide-y divide-ln text-xs max-h-96 overflow-y-auto">
      @forelse ($calendarMeetings as $cm)
        <div class="py-2.5">
          <div class="font-semibold text-ink">{{ $cm->meeting_at->format('d/m/Y H:i') }}</div>
          <div class="text-ac font-medium">{{ $cm->client->name }}</div>
          @if ($cm->details)
            <div class="text-mu truncate">{{ $cm->details }}</div>
          @endif
        </div>
      @empty
        <p class="text-mu py-4 text-center">Aucun RDV planifié ou enregistré.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let meetingIndex = 0;

function addMeetingBlock() {
  const container = document.getElementById('meetings-container');
  const idx = meetingIndex++;

  const html = `
    <div class="p-4 rounded-xl border border-ln bg-bg space-y-3 relative" id="meeting-block-${idx}">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-ac uppercase">Séance / RDV #${idx + 1}</span>
        <button type="button" onclick="document.getElementById('meeting-block-${idx}').remove()" class="text-xs text-ko hover:underline">Retirer</button>
      </div>
      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-medium text-mu mb-1">Date & heure *</label>
          <input type="datetime-local" name="meetings[${idx}][meeting_at]" class="inp" value="{{ date('Y-m-d\TH:i') }}" required>
        </div>
        <div>
          <label class="block text-xs font-medium text-mu mb-1">Revenu total (DA)</label>
          <input type="number" step="0.01" min="0" name="meetings[${idx}][total_income]" class="inp" value="0">
        </div>
      </div>
      <div>
        <label class="block text-xs font-medium text-mu mb-1">Détails du rendez-vous</label>
        <textarea name="meetings[${idx}][details]" rows="2" class="inp"></textarea>
      </div>
      <div>
        <label class="block text-xs font-medium text-mu mb-1">Notes</label>
        <input type="text" name="meetings[${idx}][notes]" class="inp">
      </div>
      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-medium text-mu mb-1">Proformas (PDF, JPG, PNG)</label>
          <input type="file" name="meetings[${idx}][proformas][]" multiple accept=".pdf,.jpg,.jpeg,.png" class="text-xs text-mu">
        </div>
        <div>
          <label class="block text-xs font-medium text-mu mb-1">Factures (PDF, JPG, PNG)</label>
          <input type="file" name="meetings[${idx}][factures][]" multiple accept=".pdf,.jpg,.jpeg,.png" class="text-xs text-mu">
        </div>
      </div>
    </div>
  `;
  container.insertAdjacentHTML('beforeend', html);
}

addMeetingBlock();
</script>
@endpush
