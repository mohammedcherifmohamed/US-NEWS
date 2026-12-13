@php
  $unreadNotifications = auth()->check()
    ? \App\Models\AppNotification::where('user_id', auth()->id())->whereNull('read_at')->latest()->take(10)->get()
    : collect();
@endphp

<header class="sticky top-0 z-10 flex items-center justify-between gap-3 px-4 md:px-6 h-14 border-b border-ln bg-sf">
  <h1 class="font-semibold text-base truncate">@yield('page-title', 'YASRA TEX')</h1>

  @auth
    <div class="flex items-center gap-3 shrink-0">
      <div class="relative">
        <button type="button" onclick="document.getElementById('notif-panel').classList.toggle('hidden')" class="btn py-1.5 px-2.5 relative" aria-label="Notifications">
          <i data-lucide="bell" class="w-4 h-4"></i>
          @if ($unreadNotifications->count() > 0)
            <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-semibold rounded-full bg-ko text-white">
              {{ $unreadNotifications->count() }}
            </span>
          @endif
        </button>

        <div id="notif-panel" class="hidden absolute right-0 top-11 w-80 bg-sf border border-ln rounded-xl shadow-lg z-30 overflow-hidden">
          <div class="px-3 py-2 border-b border-ln text-xs font-semibold text-mu uppercase">Notifications</div>
          <div class="divide-y divide-ln max-h-72 overflow-y-auto">
            @forelse ($unreadNotifications as $notif)
              <form method="POST" action="{{ route('notifications.read', $notif) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full text-left px-3 py-2.5 text-xs hover:bg-bg transition-colors">
                  <div class="text-ink font-medium">{{ $notif->message }}</div>
                  <div class="text-mu mt-0.5">{{ $notif->created_at->diffForHumans() }}</div>
                </button>
              </form>
            @empty
              <div class="px-3 py-4 text-xs text-mu text-center">Aucune nouvelle notification.</div>
            @endforelse
          </div>
        </div>
      </div>

      <div class="text-right leading-tight">
        <div class="text-sm font-medium text-ink">{{ auth()->user()->name }}</div>
        <div class="text-xs text-mu">{{ auth()->user()->role }}</div>
      </div>
      <a href="{{ route('account.password.edit') }}" class="md:hidden p-1.5 rounded-lg border border-ln text-mu hover:text-ink" title="Changer mon mot de passe">
        <i data-lucide="key-round" class="w-4 h-4"></i>
      </a>
    </div>
  @endauth
</header>
