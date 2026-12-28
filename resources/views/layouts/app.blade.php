<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Kelayakan Fuzzy Sugeno')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                    colors: { brand: '#2563eb' },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
@php
    $hasRoute = static fn (string $name): bool => \Illuminate\Support\Facades\Route::has($name);
    $simulationRoute = $hasRoute('sugeno.index') ? route('sugeno.index') : route('fuzzy.index');
    $historyRoute = $hasRoute('sugeno.riwayat') ? route('sugeno.riwayat') : route('riwayat.index');
    $rulesRoute = $hasRoute('sugeno.aturan') ? route('sugeno.aturan') : route('pengaturan.index');
@endphp
<div class="min-h-screen lg:flex">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white px-5 py-6 transition-transform lg:static lg:translate-x-0">
        <a href="{{ url('/') }}" class="mb-10 flex items-center gap-3 px-2">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-600 text-lg font-extrabold text-white">FS</span>
            <span><strong class="block text-sm font-bold tracking-tight">Fuzzy Sugeno</strong><small class="text-xs text-slate-500">Sistem kelayakan pakar</small></span>
        </a>
        <p class="mb-3 px-2 text-[11px] font-bold uppercase tracking-[.18em] text-slate-400">Ruang kerja</p>
        <nav class="space-y-1" aria-label="Navigasi utama">
            @php($items = [
                ['label' => 'Simulasi Kelayakan', 'icon' => '⌁', 'href' => $simulationRoute, 'active' => request()->routeIs('sugeno.index', 'fuzzy.index', 'fuzzy.calculate')],
                ['label' => 'Riwayat & Laporan', 'icon' => '▤', 'href' => $historyRoute, 'active' => request()->routeIs('sugeno.riwayat', 'riwayat.index', 'laporan.index')],
                ['label' => 'Basis Aturan Pakar', 'icon' => '⌘', 'href' => $rulesRoute, 'active' => request()->routeIs('sugeno.aturan', 'pengaturan.index')],
            ])
            @foreach ($items as $item)
                <a href="{{ $item['href'] }}" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-medium {{ $item['active'] ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}" @if ($item['active']) aria-current="page" @endif>
                    <span class="grid h-7 w-7 place-items-center rounded-lg bg-current/10 text-base">{{ $item['icon'] }}</span>{{ $item['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="mt-auto border-t border-slate-100 pt-4 text-xs text-slate-500">Metode analisis: <strong class="text-slate-700">Fuzzy Sugeno</strong></div>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur lg:px-8">
            <div class="flex items-center gap-3"><button type="button" class="grid h-10 w-10 place-items-center rounded-lg border border-slate-200 text-slate-600 lg:hidden" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" aria-label="Buka menu">☰</button><div><p class="text-xs text-slate-500">Ruang kerja</p><h1 class="text-sm font-bold">@yield('page-heading', 'Sistem Kelayakan')</h1></div></div>
            <div class="flex items-center gap-3"><span class="hidden text-right sm:block"><strong class="block text-xs">{{ auth()->user()->name ?? 'Administrator' }}</strong><small class="text-[11px] text-slate-500">Pengelola sistem</small></span><span class="grid h-9 w-9 place-items-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}</span></div>
        </header>
        <main class="mx-auto max-w-[1440px] p-4 sm:p-6 lg:p-8">@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
