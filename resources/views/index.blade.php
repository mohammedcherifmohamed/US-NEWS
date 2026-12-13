@extends('layouts.yasratex')

@section('title', 'YASRA TEX – Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
  <div class="bg-sf border border-ln rounded-xl p-4">
    <div class="flex justify-between text-mu text-xs font-medium">Hôtels actifs <i data-lucide="building-2" class="w-4 h-4"></i></div>
    <div class="text-2xl font-semibold mt-2">{{ $activeHotelsCount }}</div>
  </div>
  <div class="bg-sf border border-ln rounded-xl p-4">
    <div class="flex justify-between text-mu text-xs font-medium">Livraisons totales <i data-lucide="truck" class="w-4 h-4"></i></div>
    <div class="text-2xl font-semibold mt-2">{{ $totalDeliveriesCount }}</div>
  </div>
  <div class="bg-sf border border-ln rounded-xl p-4">
    <div class="flex justify-between text-mu text-xs font-medium">En cours / attente <i data-lucide="clock" class="w-4 h-4"></i></div>
    <div class="text-2xl font-semibold mt-2">{{ $pendingDeliveriesCount }}</div>
  </div>
  <div class="bg-sf border border-ln rounded-xl p-4">
    <div class="flex justify-between text-mu text-xs font-medium">Rapports à valider <i data-lucide="file-text" class="w-4 h-4"></i></div>
    <div class="text-2xl font-semibold mt-2">{{ $reportsToValidateCount }}</div>
  </div>
  <div class="bg-sf border border-ln rounded-xl p-4">
    <div class="flex justify-between text-mu text-xs font-medium">Factures non réglées <i data-lucide="receipt" class="w-4 h-4"></i></div>
    <div class="text-2xl font-semibold mt-2">{{ $unpaidInvoicesCount }}</div>
  </div>
</div>

<div class="grid lg:grid-cols-3 gap-4">
  <div class="bg-sf border border-ln rounded-xl p-4 lg:col-span-2">
    <div class="flex items-center justify-between">
      <h2 class="font-medium flex items-center gap-2"><i data-lucide="bar-chart-2" class="w-4 h-4 text-ac"></i> Livraisons par mois</h2>
      <span class="text-xs text-mu">6 derniers mois</span>
    </div>
    <div class="flex items-end gap-3 h-44 mt-4">
      @foreach ($monthlyDeliveries as $m)
        @php $height = $m['count'] > 0 ? max(10, round(($m['count'] / $maxMonthly) * 100)) : 2; @endphp
        <div class="flex-1 flex flex-col items-center justify-end h-full gap-1">
          <span class="text-xs text-mu">{{ $m['count'] }}</span>
          <div class="w-full rounded-sm {{ $m['count'] > 0 ? 'bg-ac' : 'bg-ln' }}" style="height:{{ $height }}%"></div>
          <span class="text-[11px] text-mu text-center">{{ $m['label'] }}</span>
        </div>
      @endforeach
    </div>
  </div>

  <div class="bg-sf border border-ln rounded-xl p-4">
    <h2 class="font-medium mb-2 flex items-center gap-2"><i data-lucide="check-square" class="w-4 h-4 text-ac"></i> À traiter</h2>
    <div class="divide-y divide-ln">
      <a href="{{ route('reports.index', ['status' => 'À valider']) }}" class="flex items-center justify-between py-2.5 hover:text-ac">
        <span class="flex items-center gap-2"><i data-lucide="file-text" class="w-4 h-4 text-mu"></i> <b>{{ $reportsToValidateCount }}</b> rapports à valider</span>
        <i data-lucide="chevron-right" class="w-4 h-4 text-mu"></i>
      </a>
      <a href="{{ route('deliveries.index', ['status' => 'Échec']) }}" class="flex items-center justify-between py-2.5 hover:text-ac">
        <span class="flex items-center gap-2"><i data-lucide="alert-circle" class="w-4 h-4 text-mu"></i> <b>{{ $failedDeliveriesCount }}</b> livraisons en échec</span>
        <i data-lucide="chevron-right" class="w-4 h-4 text-mu"></i>
      </a>
      <a href="{{ route('invoices.index', ['status' => 'Non réglée']) }}" class="flex items-center justify-between py-2.5 hover:text-ac">
        <span class="flex items-center gap-2"><i data-lucide="receipt" class="w-4 h-4 text-mu"></i> <b>{{ $unpaidInvoicesCount }}</b> factures non réglées</span>
        <i data-lucide="chevron-right" class="w-4 h-4 text-mu"></i>
      </a>
      @foreach ($dueReminders as $rem)
        <div class="py-2.5 flex items-center justify-between gap-2 text-xs">
          <a href="{{ route('hotels.show', $rem->hotel_id) }}" class="hover:text-ac">
            <b>Relance {{ $rem->hotel->name }}</b> : {{ $rem->note }}
          </a>
          <form method="POST" action="{{ route('reminders.done', $rem) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn text-[11px] py-0.5 px-2">Fait</button>
          </form>
        </div>
      @endforeach
    </div>
  </div>
</div>

<div class="grid lg:grid-cols-3 gap-4">
  <div class="bg-sf border border-ln rounded-xl p-4">
    <h2 class="font-medium mb-2 flex items-center gap-2"><i data-lucide="users" class="w-4 h-4 text-ac"></i> Livraisons par employé</h2>
    <div class="divide-y divide-ln text-sm">
      @forelse ($deliveriesPerEmployee as $emp)
        <div class="py-2 flex justify-between">
          <span>{{ $emp->name }}</span>
          <span class="font-semibold">{{ $emp->deliveries_count }}</span>
        </div>
      @empty
        <p class="text-xs text-mu py-2">Aucun livreur.</p>
      @endforelse
    </div>
  </div>

  <div class="bg-sf border border-ln rounded-xl p-4">
    <h2 class="font-medium mb-2 flex items-center gap-2"><i data-lucide="repeat" class="w-4 h-4 text-wa"></i> Suggestions de réapprovisionnement</h2>
    <div class="divide-y divide-ln text-sm">
      @forelse ($reorderSuggestions as $h)
        <a href="{{ route('hotels.show', $h) }}" class="py-2 flex justify-between hover:text-ac">
          <span>{{ $h->name }}</span>
          <span class="text-xs text-mu">{{ $h->last_purchase_at ? \Carbon\Carbon::parse($h->last_purchase_at)->format('d/m/Y') : 'Aucun achat' }}</span>
        </a>
      @empty
        <p class="text-xs text-mu py-2">Aucune suggestion pour le moment.</p>
      @endforelse
    </div>
  </div>

  <div class="bg-sf border border-ln rounded-xl p-4">
    <h2 class="font-medium mb-2 flex items-center gap-2"><i data-lucide="activity" class="w-4 h-4 text-ac"></i> Activité récente</h2>
    <div class="divide-y divide-ln text-xs">
      @forelse ($recentActivity as $act)
        <div class="py-2">
          <span class="font-medium">{{ $act->user?->name ?? 'Système' }}</span>
          <span class="text-mu">• {{ $act->delivery?->number }} ({{ $act->to_value }})</span>
          <div class="text-mu">{{ $act->created_at->diffForHumans() }}</div>
        </div>
      @empty
        <p class="text-xs text-mu py-2">Aucune activité récente.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
