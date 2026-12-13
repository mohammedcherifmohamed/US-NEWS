<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'YASRA TEX – Connexion')</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script src="{{ asset('lucide.min.js') }}"></script>
<script>
tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','system-ui','sans-serif']},colors:{bg:'var(--bg)',sf:'var(--sf)',ln:'var(--ln)',ink:'var(--ink)',mu:'var(--mu)',ac:'var(--ac)',as:'var(--as)',ok:'var(--ok)',ko:'var(--ko)',wa:'var(--wa)',bl:'var(--bl)'}}}}
</script>
<style>
:root{--bg:#f5f6f7;--sf:#fff;--ln:#e2e5e9;--ink:#17212b;--mu:#667381;--ac:#0b7a6e;--acf:#fff;--as:#e3f1ee;--ok:#15803d;--ko:#b42318;--wa:#b45309;--bl:#1d4ed8}
body{background:var(--bg);color:var(--ink)}
</style>
<style type="text/tailwindcss">
@layer components{
  .btn{@apply inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg text-sm font-medium border border-ln bg-sf text-ink hover:bg-bg hover:border-ac shadow-sm transition-all duration-150 active:scale-[0.98] cursor-pointer}
  .btn-p{@apply bg-ac border-ac text-white hover:opacity-90}
  .inp{@apply w-full px-3 py-2 text-sm rounded-lg border border-ln bg-sf text-ink focus:outline-none focus:border-ac focus:ring-2 focus:ring-ac}
}
</style>
@stack('styles')
</head>
<body class="font-sans text-sm min-h-screen flex items-center justify-center p-4">
  @yield('content')
  @stack('scripts')
</body>
</html>
