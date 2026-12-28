<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Sistem Kelayakan Diskon Pelanggan')</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('css/workspace.css') }}">
<script src="https://unpkg.com/lucide@1.96.0/dist/umd/lucide.min.js" defer></script>
<script src="{{ asset('js/icons.js') }}" defer></script>
@if (request()->routeIs('dashboard'))
    <script src="{{ asset('js/dashboard.js') }}" defer></script>
@endif
</head>
<body class="@yield('body-class')">
@php
    $navigation = [
        'dashboard' => ['Dashboard Analisis', 'layout-dashboard'],
        'pelanggan.index' => ['Data Pelanggan', 'users-round'],
        'transaksi.index' => ['Transaksi', 'receipt-text'],
        'fuzzy.index' => ['Simulasi Kelayakan', 'calculator'],
        'riwayat.index' => ['Riwayat Keputusan', 'history'],
        'pengaturan.index' => ['Aturan & Ambang Batas', 'sliders-horizontal'],
        'laporan.index' => ['Laporan', 'file-chart-column'],
        'pelanggan.impor-form' => ['Impor Data', 'upload'],
    ];
    $activeNavigation = collect($navigation)->first(function (array $item, string $routeName): bool {
        return request()->routeIs($routeName)
            || ($routeName === 'pelanggan.index' && request()->routeIs('pelanggan.create', 'pelanggan.show', 'pelanggan.edit'))
            || ($routeName === 'fuzzy.index' && request()->routeIs('fuzzy.calculate'));
    });
    $mobileNavigation = [
        'dashboard' => ['Ringkasan', 'layout-dashboard'],
        'pelanggan.index' => ['Pelanggan', 'users-round'],
        'transaksi.index' => ['Transaksi', 'receipt-text'],
        'fuzzy.index' => ['Hitung', 'calculator'],
    ];
@endphp
<aside class="app-sidebar">
    <a class="site-brand" href="{{ route('dashboard') }}" aria-label="Sistem Kelayakan Diskon">
        <span class="site-brand__mark" aria-hidden="true"><i data-lucide="badge-percent"></i></span>
        <span class="site-brand__text">
            <strong>Sistem Kelayakan</strong>
            <small>Analisis pelanggan</small>
        </span>
    </a>

    <p class="sidebar-label">RUANG KERJA</p>
    <nav class="site-nav" aria-label="Navigasi utama">
        @foreach ($navigation as $routeName => [$label, $icon])
            @php
                $isActive = request()->routeIs($routeName)
                    || ($routeName === 'pelanggan.index' && request()->routeIs('pelanggan.create', 'pelanggan.show', 'pelanggan.edit'))
                    || ($routeName === 'fuzzy.index' && request()->routeIs('fuzzy.calculate'));
            @endphp
            <a href="{{ route($routeName) }}" @if ($isActive) aria-current="page" @endif>
                <i data-lucide="{{ $icon }}" aria-hidden="true"></i>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sidebar-user">
        <span class="sidebar-user__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <span class="sidebar-user__name">{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" aria-label="Keluar">
                <i data-lucide="log-out" aria-hidden="true"></i>
            </button>
        </form>
    </div>
</aside>

<header class="mobile-topbar">
    <a class="site-brand" href="{{ route('dashboard') }}" aria-label="Sistem Kelayakan Diskon">
        <span class="site-brand__mark" aria-hidden="true"><i data-lucide="badge-percent"></i></span>
        <span class="site-brand__text">
            <strong>Sistem Diskon</strong>
            <small>Analisis pelanggan</small>
        </span>
    </a>
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="mobile-topbar__logout" type="submit" aria-label="Keluar">
            <i data-lucide="log-out" aria-hidden="true"></i>
        </button>
    </form>
</header>

<nav class="mobile-bottom-nav" aria-label="Navigasi bawah">
    @foreach ($mobileNavigation as $routeName => [$label, $icon])
        @php
            $isActive = request()->routeIs($routeName)
                || ($routeName === 'pelanggan.index' && request()->routeIs('pelanggan.create', 'pelanggan.show', 'pelanggan.edit'))
                || ($routeName === 'fuzzy.index' && request()->routeIs('fuzzy.calculate'));
        @endphp
        <a href="{{ route($routeName) }}" @if ($isActive) aria-current="page" @endif>
            <i data-lucide="{{ $icon }}" aria-hidden="true"></i>
            <span>{{ $label }}</span>
        </a>
    @endforeach
    <details class="mobile-nav-more">
        <summary aria-label="Buka menu lainnya">
            <i data-lucide="ellipsis" aria-hidden="true"></i>
            <span>Lainnya</span>
        </summary>
        <div class="mobile-nav-more__menu">
            @foreach ($navigation as $routeName => [$label, $icon])
                @if (! array_key_exists($routeName, $mobileNavigation))
                    @php
                        $isActive = request()->routeIs($routeName);
                    @endphp
                    <a href="{{ route($routeName) }}" @if ($isActive) aria-current="page" @endif>
                        <i data-lucide="{{ $icon }}" aria-hidden="true"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endif
            @endforeach
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <i data-lucide="log-out" aria-hidden="true"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </details>
</nav>

<div class="app-content">
    <header class="workspace-header">
        <div class="workspace-breadcrumb">
            <span>Ruang kerja</span>
            <i data-lucide="chevron-right" aria-hidden="true"></i>
            <strong>{{ $activeNavigation[0] ?? 'Halaman' }}</strong>
        </div>
        <div class="workspace-header__actions">
            <form method="get" action="{{ route('dashboard') }}" class="workspace-search">
                <i data-lucide="search" aria-hidden="true"></i>
                <label class="visually-hidden" for="workspace-search">Cari nama atau ID pelanggan</label>
                <input id="workspace-search" name="cari" type="search" value="{{ request()->routeIs('dashboard') ? request('cari') : '' }}" placeholder="Cari nama/ID pelanggan...">
                <kbd>/</kbd>
            </form>
            <a class="button workspace-create" href="{{ route('transaksi.index') }}#form-transaksi">
                <i data-lucide="plus" aria-hidden="true"></i>
                <span>Tambah transaksi</span>
            </a>
        </div>
    </header>

    <main class="page-shell">
        @if (session('pesan'))
            <div class="notice" role="status">{{ session('pesan') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice notice--error" role="alert">{{ $errors->first() }}</div>
        @endif
        @yield('isi')
    </main>
</div>
</body>
</html>
