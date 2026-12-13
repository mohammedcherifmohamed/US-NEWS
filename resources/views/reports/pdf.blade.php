<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Rapport {{ $report->number }}</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #17212b; }
  h1 { font-size: 18px; color: #0b7a6e; margin-bottom: 4px; }
  .meta { width: 100%; border-collapse: collapse; margin: 16px 0; }
  .meta td { padding: 6px 8px; border: 1px solid #e2e5e9; }
  .meta td.label { background: #f5f6f7; font-weight: bold; width: 30%; }
  .section { margin-top: 16px; }
  .section h2 { font-size: 13px; border-bottom: 1px solid #e2e5e9; padding-bottom: 4px; }
</style>
</head>
<body>
  <h1>YASRA TEX — Rapport terrain {{ $report->number }}</h1>
  <div>Statut : <strong>{{ $report->status }}</strong></div>

  <table class="meta">
    <tr><td class="label">Hôtel</td><td>{{ $report->hotel->name }} ({{ $report->hotel->city }})</td></tr>
    <tr><td class="label">Livreur</td><td>{{ $report->employee->name }}</td></tr>
    <tr><td class="label">Livraison</td><td>{{ $report->delivery->number }} — {{ $report->delivery->product->name ?? '' }}</td></tr>
    <tr><td class="label">Date</td><td>{{ $report->report_date->format('d/m/Y') }}</td></tr>
    <tr><td class="label">Quantité</td><td>{{ $report->quantity }}</td></tr>
    @if ($report->isValidated())
      <tr><td class="label">Validé par</td><td>{{ $report->validator?->name }} le {{ $report->validated_at?->format('d/m/Y H:i') }}</td></tr>
    @endif
  </table>

  <div class="section">
    <h2>Retour client</h2>
    <p>{{ $report->client_feedback }}</p>
  </div>

  @if ($report->observations)
    <div class="section">
      <h2>Observations</h2>
      <p>{{ $report->observations }}</p>
    </div>
  @endif

  @if ($report->commercial_comment)
    <div class="section">
      <h2>Commentaire commercial</h2>
      <p>{{ $report->commercial_comment }}</p>
    </div>
  @endif

  <div class="section">
    <h2>Pièces jointes</h2>
    @if ($report->attachments->isNotEmpty())
      <ul>
        @foreach ($report->attachments as $att)
          <li>{{ $att->original_name }}</li>
        @endforeach
      </ul>
    @else
      <p>Aucune pièce jointe.</p>
    @endif
  </div>
</body>
</html>
