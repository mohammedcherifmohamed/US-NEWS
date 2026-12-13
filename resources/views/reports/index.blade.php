@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Rapports terrain')
@section('page-title', auth()->user()->hasRole('Livreur') ? 'Mes rapports' : 'Rapports terrain')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher (N°, hôtel, retour)..." class="inp max-w-xs">

    <select name="status" class="inp w-auto">
      <option value="">Tous les statuts</option>
      @foreach ($statuses as $st)
        @if (auth()->user()->hasRole('Livreur') || $st !== 'Brouillon')
          <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
        @endif
      @endforeach
    </select>

    @if (! auth()->user()->hasRole('Livreur'))
      <select name="employee_id" class="inp w-auto">
        <option value="">Tous les livreurs</option>
        @foreach ($employees as $emp)
          <option value="{{ $emp->id }}" {{ (string) request('employee_id') === (string) $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
        @endforeach
      </select>

      <select name="hotel_id" class="inp w-auto">
        <option value="">Tous les hôtels</option>
        @foreach ($hotels as $h)
          <option value="{{ $h->id }}" {{ (string) request('hotel_id') === (string) $h->id ? 'selected' : '' }}>{{ $h->name }}</option>
        @endforeach
      </select>

      <input type="date" name="date" value="{{ request('date') }}" class="inp w-auto">
    @endif

    <button type="submit" class="btn">Filtrer</button>
    @if (request()->hasAny(['q', 'status', 'employee_id', 'hotel_id', 'date']))
      <a href="{{ route('reports.index') }}" class="btn text-mu">Réinitialiser</a>
    @endif
  </form>

  @can('create reports')
    <a href="{{ route('reports.create') }}" class="btn btn-p">
      <i data-lucide="file-plus" class="w-4 h-4"></i>
      <span>Nouveau rapport</span>
    </a>
  @endcan
</div>

<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">N°</th>
          <th class="py-3 px-4 font-medium">Date</th>
          <th class="py-3 px-4 font-medium">Hôtel</th>
          @if (! auth()->user()->hasRole('Livreur'))
            <th class="py-3 px-4 font-medium">Livreur</th>
          @endif
          <th class="py-3 px-4 font-medium">Qté</th>
          <th class="py-3 px-4 font-medium">Statut</th>
          <th class="py-3 px-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($reports as $report)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-mono text-xs font-medium">
              <a href="{{ route('reports.show', $report) }}" class="text-ac hover:underline">{{ $report->number }}</a>
            </td>
            <td class="py-3 px-4 text-mu">{{ $report->report_date->format('d/m/Y') }}</td>
            <td class="py-3 px-4 font-medium">{{ $report->hotel->name }}</td>
            @if (! auth()->user()->hasRole('Livreur'))
              <td class="py-3 px-4 text-mu">{{ $report->employee->name }}</td>
            @endif
            <td class="py-3 px-4">{{ $report->quantity }}</td>
            <td class="py-3 px-4">
              @php
                $badge = match($report->status) {
                  'Validé' => 'bg-ok/10 text-ok',
                  'À corriger' => 'bg-ko/10 text-ko',
                  'À valider' => 'bg-wa/10 text-wa',
                  default => 'bg-bg text-mu',
                };
              @endphp
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                {{ $report->status }}
              </span>
            </td>
            <td class="py-3 px-4 text-right">
              <div class="inline-flex items-center gap-2">
                <a href="{{ route('reports.show', $report) }}" class="btn text-xs py-1 px-2.5">Voir</a>
                <a href="{{ route('reports.pdf', $report) }}" class="btn text-xs py-1 px-2.5">PDF</a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="py-8 px-4 text-center text-mu">Aucun rapport trouvé.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div>
  {{ $reports->links() }}
</div>
@endsection
