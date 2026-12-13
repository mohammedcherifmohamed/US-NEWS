@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Modifier ' . $report->number)
@section('page-title', 'Modifier le rapport ' . $report->number)

@section('content')
<div class="max-w-2xl bg-sf border border-ln rounded-xl p-6 space-y-4">
  @if ($report->status === 'À corriger' && $report->correction_reason)
    <div class="p-3 rounded-lg border border-ko/30 bg-ko/10 text-ko text-sm">
      <strong>Demande de correction :</strong> {{ $report->correction_reason }}
    </div>
  @endif

  <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label class="block text-xs font-medium text-mu mb-1">Hôtel</label>
        <input type="text" class="inp bg-bg" value="{{ $report->hotel->name }}" readonly>
      </div>
      <div>
        <label for="report_date" class="block text-xs font-medium text-mu mb-1">Date *</label>
        <input id="report_date" name="report_date" type="date" class="inp" value="{{ old('report_date', $report->report_date->format('Y-m-d')) }}" required>
      </div>
      <div>
        <label for="quantity" class="block text-xs font-medium text-mu mb-1">Quantité *</label>
        <input id="quantity" name="quantity" type="number" min="1" class="inp" value="{{ old('quantity', $report->quantity) }}" required>
      </div>
    </div>

    <div>
      <label for="client_feedback" class="block text-xs font-medium text-mu mb-1">Retour client *</label>
      <textarea id="client_feedback" name="client_feedback" rows="3" class="inp" required>{{ old('client_feedback', $report->client_feedback) }}</textarea>
    </div>

    <div>
      <label for="observations" class="block text-xs font-medium text-mu mb-1">Observations</label>
      <textarea id="observations" name="observations" rows="3" class="inp">{{ old('observations', $report->observations) }}</textarea>
    </div>

    <div>
      <label for="attachments" class="block text-xs font-medium text-mu mb-1">Ajouter des pièces jointes</label>
      <input id="attachments" name="attachments[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf" class="text-sm text-mu">
    </div>

    <div class="flex flex-wrap items-center gap-2 pt-2">
      <button type="submit" name="action" value="submit" class="btn btn-p">Soumettre le rapport</button>
      <button type="submit" name="action" value="draft" class="btn">Enregistrer en brouillon</button>
      <a href="{{ route('reports.show', $report) }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
