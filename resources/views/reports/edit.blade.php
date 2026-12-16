@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Modifier ' . $report->number)
@section('page-title', 'Modifier le rapport ' . $report->number)

@section('content')
<div class="max-w-3xl bg-sf border border-ln rounded-xl p-6 space-y-4">
  @if ($report->status === 'À corriger' && $report->correction_reason)
    <div class="p-3 rounded-lg border border-ko/30 bg-ko/10 text-ko text-sm">
      <strong>Demande de correction :</strong> {{ $report->correction_reason }}
    </div>
  @endif

  <form method="POST" action="{{ route('reports.update', $report) }}" class="space-y-4">
    @csrf
    @method('PUT')

    <div class="grid md:grid-cols-3 gap-4">
      <div>
        <label for="report_date" class="block text-xs font-medium text-mu mb-1">Date du rapport *</label>
        <input id="report_date" name="report_date" type="date" class="inp" value="{{ old('report_date', $report->report_date->format('Y-m-d')) }}" required>
      </div>
      <div class="md:col-span-2">
        <label for="title" class="block text-xs font-medium text-mu mb-1">Titre / Résumé</label>
        <input id="title" name="title" type="text" class="inp" value="{{ old('title', $report->title) }}">
      </div>
    </div>

    <div>
      <label for="notes" class="block text-xs font-medium text-mu mb-1">Rédaction libre / Notes générales</label>
      <textarea id="notes" name="notes" rows="5" class="inp">{{ old('notes', $report->notes) }}</textarea>
    </div>

    <div class="flex flex-wrap items-center gap-2 pt-2">
      <button type="submit" name="action" value="submit" class="btn btn-p">Soumettre le rapport</button>
      <button type="submit" name="action" value="draft" class="btn">Enregistrer en brouillon</button>
      <a href="{{ route('reports.show', $report) }}" class="btn">Annuler</a>
    </div>
  </form>
</div>
@endsection
