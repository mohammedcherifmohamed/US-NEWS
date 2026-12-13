@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Factures')
@section('page-title', 'Factures')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
  <form method="GET" action="{{ route('invoices.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par code..." class="inp max-w-xs">
    <select name="status" class="inp w-auto">
      <option value="">Tous les statuts</option>
      @foreach ($statuses as $st)
        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn">Filtrer</button>
    @if (request()->hasAny(['q', 'status']))
      <a href="{{ route('invoices.index') }}" class="btn text-mu">Réinitialiser</a>
    @endif
  </form>

  <a href="{{ route('invoices.create') }}" class="btn btn-p">
    <i data-lucide="plus" class="w-4 h-4"></i>
    <span>Nouvelle facture</span>
  </a>
</div>

<div class="bg-sf border border-ln rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-ln bg-bg text-xs text-mu uppercase">
          <th class="py-3 px-4 font-medium">Code</th>
          <th class="py-3 px-4 font-medium">Hôtel</th>
          <th class="py-3 px-4 font-medium">Statut</th>
          <th class="py-3 px-4 font-medium">Pièce jointe</th>
          <th class="py-3 px-4 font-medium">Date</th>
          <th class="py-3 px-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-ln text-sm">
        @forelse ($invoices as $invoice)
          <tr class="hover:bg-bg/50">
            <td class="py-3 px-4 font-mono font-medium">{{ $invoice->code }}</td>
            <td class="py-3 px-4 text-mu">{{ $invoice->hotel?->name ?? '—' }}</td>
            <td class="py-3 px-4">
              @if ($invoice->isPaid())
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-ok/10 text-ok">Réglée</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-wa/10 text-wa">Non réglée</span>
              @endif
            </td>
            <td class="py-3 px-4 text-xs">
              @if ($invoice->attachment_path)
                <a href="{{ asset('storage/' . $invoice->attachment_path) }}" target="_blank" class="text-ac hover:underline">
                  {{ $invoice->attachment_name }}
                </a>
              @else
                <span class="text-mu">—</span>
              @endif
            </td>
            <td class="py-3 px-4 text-mu text-xs">{{ $invoice->created_at->format('d/m/Y') }}</td>
            <td class="py-3 px-4 text-right">
              <div class="inline-flex items-center gap-2">
                <a href="{{ route('invoices.edit', $invoice) }}" class="btn text-xs py-1 px-2.5">Modifier</a>
                <form method="POST" action="{{ route('invoices.toggle-status', $invoice) }}" class="inline">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn text-xs py-1 px-2.5 {{ $invoice->isPaid() ? 'text-wa' : 'text-ok border-ok/40' }}">
                    {{ $invoice->isPaid() ? 'Marquer Non réglée' : 'Marquer Réglée' }}
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="py-8 px-4 text-center text-mu">Aucune facture trouvée.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div>
  {{ $invoices->links() }}
</div>
@endsection
