@extends('layouts.yasratex')

@section('title', 'YASRA TEX – ' . $report->number)
@section('page-title', 'Rapport ' . $report->number)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <div class="text-sm text-mu">
    Statut : <span class="font-semibold text-ink">{{ $report->status }}</span>
    @if ($report->isValidated())
      • Validé par <b>{{ $report->validator?->name }}</b> le {{ $report->validated_at?->format('d/m/Y H:i') }}
    @endif
  </div>
  <div class="flex items-center gap-2">
    @if ($report->canBeEditedBy(auth()->user()))
      <a href="{{ route('reports.edit', $report) }}" class="btn btn-p">Modifier</a>
    @endif
    <a href="{{ route('reports.pdf', $report) }}" class="btn">
      <i data-lucide="file-down" class="w-4 h-4"></i>
      <span>Exporter PDF</span>
    </a>
    <a href="{{ route('reports.index') }}" class="btn">Retour</a>
  </div>
</div>

@if ($report->status === 'À corriger' && $report->correction_reason)
  <div class="p-4 rounded-xl border border-ko/30 bg-ko/10 text-ko text-sm">
    <strong>Correction demandée :</strong> {{ $report->correction_reason }}
  </div>
@endif

<div class="grid lg:grid-cols-3 gap-4">
  <div class="bg-sf border border-ln rounded-xl p-5 space-y-3 h-fit">
    <h2 class="font-semibold text-base">Informations</h2>
    <dl class="space-y-2 text-sm">
      <div class="flex justify-between gap-2"><dt class="text-mu">Livraison</dt><dd class="font-mono text-xs">{{ $report->delivery->number }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Hôtel</dt><dd class="font-medium text-right">{{ $report->hotel->name }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Livreur</dt><dd class="text-right">{{ $report->employee->name }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Date</dt><dd class="text-right">{{ $report->report_date->format('d/m/Y') }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-mu">Quantité</dt><dd class="text-right">{{ $report->quantity }}</dd></div>
    </dl>
  </div>

  <div class="lg:col-span-2 space-y-4">
    <div class="bg-sf border border-ln rounded-xl p-5 space-y-4">
      <div>
        <h3 class="text-xs font-medium text-mu uppercase mb-1">Retour client</h3>
        <p class="text-sm whitespace-pre-line">{{ $report->client_feedback }}</p>
      </div>
      @if ($report->observations)
        <div class="pt-3 border-t border-ln">
          <h3 class="text-xs font-medium text-mu uppercase mb-1">Observations</h3>
          <p class="text-sm whitespace-pre-line">{{ $report->observations }}</p>
        </div>
      @endif
      @if ($report->commercial_comment)
        <div class="pt-3 border-t border-ln">
          <h3 class="text-xs font-medium text-mu uppercase mb-1">Commentaire commercial</h3>
          <p class="text-sm whitespace-pre-line">{{ $report->commercial_comment }}</p>
        </div>
      @endif
    </div>

    <div class="bg-sf border border-ln rounded-xl p-5 space-y-2">
      <h2 class="font-semibold text-base">Pièces jointes</h2>
      @if ($report->attachments->isNotEmpty())
        <div class="divide-y divide-ln">
          @foreach ($report->attachments as $att)
            <div class="py-2 flex items-center justify-between text-sm">
              <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="text-ac hover:underline font-medium">
                {{ $att->original_name }}
              </a>
              <span class="text-xs text-mu">{{ number_format($att->file_size / 1024, 0) }} Ko</span>
            </div>
          @endforeach
        </div>
      @else
        <p class="text-xs text-mu">Aucune pièce jointe.</p>
      @endif
    </div>

    @if (! $report->isValidated())
      @can('validate reports')
        <div class="grid md:grid-cols-2 gap-4">
        <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
          <h2 class="font-semibold text-base text-ok">Valider le rapport</h2>
          <form method="POST" action="{{ route('reports.validate', $report) }}" class="space-y-3">
            @csrf
            @method('PATCH')
            <div>
              <label for="val_comment" class="block text-xs font-medium text-mu mb-1">Commentaire (optionnel)</label>
              <textarea id="val_comment" name="commercial_comment" rows="2" class="inp">{{ $report->commercial_comment }}</textarea>
            </div>
            <button type="submit" class="btn btn-p w-full">Valider et verrouiller</button>
          </form>
        </div>

        <div class="bg-sf border border-ln rounded-xl p-5 space-y-3">
          <h2 class="font-semibold text-base text-ko">Demander une correction</h2>
          <form method="POST" action="{{ route('reports.correction', $report) }}" class="space-y-3">
            @csrf
            @method('PATCH')
            <div>
              <label for="correction_reason" class="block text-xs font-medium text-mu mb-1">Raison (obligatoire) *</label>
              <textarea id="correction_reason" name="correction_reason" rows="2" class="inp" required></textarea>
            </div>
            <button type="submit" class="btn w-full text-ko border-ko/50 hover:border-ko">Renvoyer au livreur</button>
          </form>
        </div>
      </div>
      @endcan
    @endif
  </div>
</div>
@endsection
