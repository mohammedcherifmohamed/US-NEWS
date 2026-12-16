<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Rapport {{ $report->number }}</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #17212b; }
  h1 { font-size: 18px; color: #0b7a6e; margin-bottom: 4px; }
  .meta { width: 100%; border-collapse: collapse; margin: 14px 0; }
  .meta td { padding: 6px 8px; border: 1px solid #e2e5e9; }
  .meta td.label { background: #f5f6f7; font-weight: bold; width: 28%; }
  .rdv { border: 1px solid #e2e5e9; padding: 10px; margin-bottom: 10px; }
</style>
</head>
<body>
  <h1>YASRA TEX — Rapport terrain {{ $report->number }}</h1>
  <div>Statut : <strong>{{ $report->status }}</strong></div>

  <table class="meta">
    <tr><td class="label">Employé</td><td>{{ $report->employee->name }}</td></tr>
    <tr><td class="label">Date</td><td>{{ $report->report_date->format('d/m/Y') }}</td></tr>
    <tr><td class="label">Titre</td><td>{{ $report->title ?? '—' }}</td></tr>
    <tr><td class="label">Revenu total</td><td>{{ number_format($report->meetings->sum('total_income'), 2, ',', ' ') }} DA</td></tr>
    @if ($report->isValidated())
      <tr><td class="label">Validé par</td><td>{{ $report->validator?->name }} le {{ $report->validated_at?->format('d/m/Y H:i') }}</td></tr>
    @endif
  </table>

  @if ($report->notes)
    <h3>Notes générales</h3>
    <p>{{ $report->notes }}</p>
  @endif

  <h3>Rendez-vous ({{ $report->meetings->count() }})</h3>
  @foreach ($report->meetings as $m)
    <div class="rdv">
      <strong>{{ $m->client->name }}</strong> — {{ $m->meeting_at->format('d/m/Y H:i') }} ({{ number_format($m->total_income, 2, ',', ' ') }} DA)<br>
      <div>{{ $m->details }}</div>
      @if ($m->notes)<div><em>Notes : {{ $m->notes }}</em></div>@endif
      @if ($m->attachments->isNotEmpty())
        <div>Pièces jointes : {{ $m->attachments->pluck('original_name')->implode(', ') }}</div>
      @endif
    </div>
  @endforeach
</body>
</html>
