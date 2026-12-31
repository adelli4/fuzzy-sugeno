<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#842d45">
    <title>@yield('title', 'PromoPas')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="page-top" class="flex min-h-screen flex-col bg-canvas font-sans text-ink antialiased selection:bg-accent selection:text-white">
<a href="#main-content" class="sr-only fixed left-4 top-4 z-50 rounded-md bg-white px-4 py-3 font-semibold text-ink focus:not-sr-only focus:ring-2 focus:ring-accent focus:ring-offset-2">Lewati ke konten utama</a>
<header class="sticky top-0 z-20 border-y-[3px] border-ink bg-promo text-ink">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-[3.75rem] items-center justify-between gap-3 md:min-h-[4.5rem] md:gap-4">
            <a href="{{ route('hitung.index') }}" class="group flex min-w-0 max-w-[calc(100vw-5.5rem)] shrink items-center gap-3" aria-label="PromoPas, beranda">
                <span class="grid h-10 w-10 place-items-center border-2 border-ink bg-accent text-white md:h-11 md:w-11" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m7 17 10-10M8 8h.01M16 16h.01"/>
                        <circle cx="8" cy="8" r="2"/>
                        <circle cx="16" cy="16" r="2"/>
                    </svg>
                </span>
                <span class="min-w-0">
                    <strong class="block truncate text-lg font-black leading-tight tracking-[-0.04em]">PromoPas</strong>
                    <small class="block text-xs font-semibold leading-tight text-ink/70">Rekomendasi promo pelanggan</small>
                </span>
            </a>

            <nav class="hidden h-full items-center gap-1 md:flex" aria-label="Navigasi utama">
                <a href="{{ route('hitung.index') }}"
                   @class([
                       'inline-flex min-h-11 items-center border-b-2 px-4 text-sm font-semibold',
                       'border-ink text-ink' => request()->routeIs('hitung.*'),
                       'border-transparent text-ink/70 hover:border-ink hover:text-ink' => ! request()->routeIs('hitung.*'),
                   ])
                   @if (request()->routeIs('hitung.*')) aria-current="page" @endif>
                    Periksa Promo
                </a>
                <a href="{{ route('riwayat.index') }}"
                   @class([
                       'inline-flex min-h-11 items-center border-b-2 px-4 text-sm font-semibold',
                       'border-ink text-ink' => request()->routeIs('riwayat.*'),
                       'border-transparent text-ink/70 hover:border-ink hover:text-ink' => ! request()->routeIs('riwayat.*'),
                   ])
                   @if (request()->routeIs('riwayat.*')) aria-current="page" @endif>
                    Riwayat
                </a>
                <a href="{{ route('aturan.index') }}"
                   @class([
                       'inline-flex min-h-11 items-center border-b-2 px-4 text-sm font-semibold',
                       'border-ink text-ink' => request()->routeIs('aturan.*'),
                       'border-transparent text-ink/70 hover:border-ink hover:text-ink' => ! request()->routeIs('aturan.*'),
                   ])
                   @if (request()->routeIs('aturan.*')) aria-current="page" @endif>
                    Metode & Aturan
                </a>
            </nav>

            <div class="hidden items-center gap-4 md:flex">
                <a href="{{ route('akun.edit') }}" class="flex min-w-0 items-center gap-2.5 border-2 border-ink bg-white px-2 py-1.5 text-ink" aria-label="Pengaturan akun">
                    <span class="grid h-8 w-8 shrink-0 place-items-center border-2 border-ink bg-promo text-sm font-black text-ink" aria-hidden="true">{{ auth()->user()->inisial() }}</span>
                    <span class="max-w-36 truncate text-sm font-black">{{ auth()->user()->name }}</span>
                </a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="inline-flex min-h-10 items-center border-2 border-ink bg-white px-3 text-sm font-black text-ink" type="submit">Keluar</button>
                </form>
            </div>

        </div>
    </div>
</header>

<main id="main-content" class="mx-auto w-full max-w-7xl flex-1 px-4 pb-20 pt-6 sm:px-6 sm:pt-7 md:px-8 md:pb-10 md:pt-8">
    @if (session('pesan'))
        <div class="mb-6 border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-950" role="status">{{ session('pesan') }}</div>
    @endif
    @if (session('galat'))
        <div class="mb-6 border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-950" role="alert">{{ session('galat') }}</div>
    @endif
    @yield('content')
</main>

<dialog id="mobile-menu-sheet" class="mobile-menu-sheet md:hidden" aria-labelledby="mobile-menu-title">
    <div class="mobile-menu-sheet__surface px-5">
        <div class="mobile-menu-sheet__handle mx-auto flex h-10 w-16 items-center justify-center" data-sheet-handle aria-hidden="true">
            <span class="h-1 w-10 rounded-full bg-slate-300"></span>
        </div>
        <div class="flex items-start justify-between gap-4">
            <div class="flex min-w-0 items-center gap-3">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full border border-line bg-promo text-sm font-bold text-ink" aria-hidden="true">{{ auth()->user()->inisial() }}</span>
                <div class="min-w-0">
                    <h2 id="mobile-menu-title" class="text-lg font-semibold">Menu akun</h2>
                    <p class="truncate text-sm text-slate-700">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-slate-600">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <button type="button" data-bottom-sheet-close class="grid min-h-11 min-w-11 shrink-0 place-items-center text-slate-600 hover:text-ink" aria-label="Tutup menu">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
        <a href="{{ route('akun.edit') }}"
           @class([
               'mt-4 flex min-h-12 items-center justify-between border-[3px] border-ink px-4 text-sm font-black',
               'bg-promo text-ink' => request()->routeIs('akun.*'),
               'bg-white text-ink' => ! request()->routeIs('akun.*'),
           ])
           @if (request()->routeIs('akun.*')) aria-current="page" @endif>
            Pengaturan akun
            <span aria-hidden="true">→</span>
        </a>
        <form method="post" action="{{ route('logout') }}" class="mt-5 border-t-[3px] border-ink pt-4">
            @csrf
            <button class="min-h-12 w-full border-[3px] border-ink bg-white px-4 text-left text-sm font-black text-ink" type="submit">Keluar dari akun</button>
        </form>
    </div>
</dialog>

<nav class="mobile-tab-bar fixed inset-x-0 bottom-0 z-30 flex border-t border-line bg-white md:hidden" aria-label="Navigasi bawah">
    <a href="{{ route('hitung.index') }}"
       @class([
           'flex min-h-[3.75rem] flex-1 flex-col items-center justify-center gap-1 border-t-2 px-1 text-xs font-semibold',
           'border-accent bg-accent-soft text-accent' => request()->routeIs('hitung.*'),
           'border-transparent text-slate-600 hover:text-ink' => ! request()->routeIs('hitung.*'),
       ])
       @if (request()->routeIs('hitung.*')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 4.75h14v14.5H5zM8 8h8M8 12h2m4 0h2m-8 3h2m4 0h2"/>
        </svg>
        <span>Promo</span>
    </a>
    <a href="{{ route('riwayat.index') }}"
       @class([
           'flex min-h-[3.75rem] flex-1 flex-col items-center justify-center gap-1 border-t-2 px-1 text-xs font-semibold',
           'border-accent bg-accent-soft text-accent' => request()->routeIs('riwayat.*'),
           'border-transparent text-slate-600 hover:text-ink' => ! request()->routeIs('riwayat.*'),
       ])
       @if (request()->routeIs('riwayat.*')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3L4.5 9m0-4v4h4m3.5-1v4l2.5 1.5"/>
        </svg>
        <span>Riwayat</span>
    </a>
    <a href="{{ route('aturan.index') }}"
       @class([
           'flex min-h-[3.75rem] flex-1 flex-col items-center justify-center gap-1 border-t-2 px-1 text-xs font-semibold',
           'border-accent bg-accent-soft text-accent' => request()->routeIs('aturan.*'),
           'border-transparent text-slate-600 hover:text-ink' => ! request()->routeIs('aturan.*'),
       ])
       @if (request()->routeIs('aturan.*')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.5h14v13H5zM8 9h1m3 0h4m-8 3h1m3 0h4m-8 3h1m3 0h4"/>
        </svg>
        <span>Metode & Aturan</span>
    </a>
    <button id="mobile-menu-toggle" type="button"
            class="mobile-menu-toggle flex min-h-[3.75rem] flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-1 text-xs font-semibold text-slate-600"
            aria-label="Buka menu akun" aria-controls="mobile-menu-sheet" aria-haspopup="dialog" aria-expanded="false">
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <span>Menu</span>
    </button>
</nav>

@include('layouts.footer')
</body>
</html>
