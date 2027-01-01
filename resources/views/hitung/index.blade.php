@extends('layouts.app')

@section('title', 'Periksa Promo · PromoPas')
@section('page-heading', 'Periksa Promo')

@section('content')
    <div class="hero-panel mb-7 grid gap-14 border-[3px] border-ink bg-promo p-6 lg:grid-cols-[minmax(0,1fr)_22.5rem] lg:p-7" style="box-shadow: 8px 8px 0 #171717;">
        <div class="flex min-w-0 max-w-[48rem] flex-col justify-center py-1">
            <h1 id="page-heading" class="hero-panel__title font-black text-ink">
                <span class="hero-title-line block">Bingung Menentukan</span>
                <span class="hero-title-line block"><span class="promo-highlight bg-accent text-white">Promo</span> untuk Pelanggan?</span>
            </h1>
            <p class="hero-panel__copy mt-5 text-sm font-semibold text-ink sm:text-base">Proyek mini ini menyimulasikan studi kasus toko online. Metode inferensi fuzzy Sugeno mengolah total belanja dan frekuensi transaksi bulanan untuk merekomendasikan kelayakan serta kategori promo. Nilai diskon tiap kategori mengikuti aturan simulasi.</p>
        </div>
        <div class="hero-panel__discount flex flex-col justify-between border-[3px] border-ink bg-white p-5">
            <div>
                <p class="text-sm font-black uppercase">Diskon Maksimum</p>
                <strong class="mt-4 block text-5xl font-black tabular-nums tracking-[-0.08em]">{{ number_format((int) $pengaturan->diskon_z3) }}%</strong>
            </div>
            <dl class="mt-5 border-t-[3px] border-ink text-xs font-semibold">
                <div class="flex items-center justify-between gap-3 border-b-2 border-ink py-2">
                    <dt class="text-slate-600">Bentuk penerapan</dt>
                    <dd class="text-right font-black">Simulasi Fuzzy Sugeno</dd>
                </div>
                <div class="grid grid-cols-2 divide-x-2 divide-ink pt-3">
                    <div class="pr-3">
                        <dt class="text-[11px] text-slate-600">Ambang layak</dt>
                        <dd class="mt-1 text-xl font-black tabular-nums">{{ number_format(\App\Services\FuzzyService::AMBANG_DISKON, 0, ',', '.') }}%</dd>
                    </div>
                    <div class="pl-3">
                        <dt class="text-[11px] text-slate-600">Kategori tertinggi</dt>
                        <dd class="mt-1 text-sm font-black">Diskon VIP</dd>
                    </div>
                </div>
            </dl>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 max-w-3xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-950" role="alert">
            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid items-stretch gap-6 xl:grid-cols-[minmax(0,1.5fr)_minmax(18rem,0.75fr)]">
        <section id="form-cek" class="surface-card scroll-mt-24 p-5 sm:p-8" aria-labelledby="form-heading">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-5">
                <div class="min-w-0">
                    <h2 id="form-heading" class="text-2xl font-semibold tracking-[-0.04em]">Periksa Rekomendasi Promo</h2>
                    <p class="mt-1 text-sm text-slate-600">Masukkan data pelanggan untuk satu bulan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <div class="shrink-0 border-l-2 border-accent pl-3">
                        <p class="text-[13px] text-slate-600">Periode data</p>
                        <time datetime="{{ now()->timezone('Asia/Jakarta')->format('Y-m') }}" class="mt-1 block text-sm font-semibold tabular-nums text-ink">{{ now()->timezone('Asia/Jakarta')->format('m/Y') }}</time>
                    </div>
                    <div class="shrink-0 border-l border-line pl-3">
                        <p class="text-[13px] text-slate-600">Jam saat ini</p>
                        <time datetime="{{ now()->timezone('Asia/Jakarta')->toIso8601String() }}" data-live-clock class="mt-1 block text-sm font-semibold tabular-nums text-ink">{{ now()->timezone('Asia/Jakarta')->format('H:i:s') }} WIB</time>
                    </div>
                </div>
            </div>

            <form method="post" action="{{ route('hitung.proses') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="nama" class="mb-2 block text-sm font-semibold text-ink">Nama pelanggan</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" maxlength="100" autocomplete="name" required
                           class="min-h-12 w-full rounded-lg border border-slate-300 bg-white px-3 text-base text-ink placeholder:text-slate-500 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                           placeholder="Masukkan nama pelanggan" aria-describedby="nama-help">
                    <p id="nama-help" class="mt-2 text-sm leading-5 text-slate-600">Nama ini digunakan untuk mengenali hasil perhitungan dan riwayat pelanggan.</p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="total_belanja" class="mb-2 block text-sm font-semibold text-ink">Total belanja bulanan</label>
                        <div class="flex min-h-12 overflow-hidden rounded-lg border border-slate-300 focus-within:border-accent focus-within:ring-1 focus-within:ring-accent">
                            <span class="grid place-items-center border-r border-slate-200 bg-slate-50 px-4 text-base font-semibold text-slate-700">Rp</span>
                            <input id="total_belanja" name="total_belanja" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('total_belanja') }}" required
                                   class="min-w-0 flex-1 border-0 bg-white px-3 text-base text-ink focus:outline-none"
                                   placeholder="Masukkan total belanja" inputmode="decimal" aria-describedby="belanja-help">
                        </div>
                        <p id="belanja-help" class="mt-2 text-sm leading-5 text-slate-600">Nilai belanja pelanggan selama bulan berjalan.</p>
                    </div>
                    <div>
                        <label for="frekuensi" class="mb-2 block text-sm font-semibold text-ink">Jumlah transaksi bulanan</label>
                        <div class="flex min-h-12 overflow-hidden rounded-lg border border-slate-300 focus-within:border-accent focus-within:ring-1 focus-within:ring-accent">
                            <input id="frekuensi" name="frekuensi" type="number" min="0" max="100000" step="1" value="{{ old('frekuensi') }}" required
                                   class="min-w-0 flex-1 border-0 bg-white px-3 text-base text-ink focus:outline-none"
                                   placeholder="Masukkan jumlah transaksi" inputmode="numeric" aria-describedby="frekuensi-help">
                            <span class="grid place-items-center border-l border-slate-200 bg-slate-50 px-4 text-sm text-slate-700">kali</span>
                        </div>
                        <p id="frekuensi-help" class="mt-2 text-sm leading-5 text-slate-600">Hitung jumlah transaksi, bukan jumlah barang.</p>
                    </div>
                </div>

                <div class="border-t border-line pt-6">
                    <button type="submit" class="neo-button inline-flex min-h-12 w-full items-center justify-center gap-2 border-[3px] border-ink bg-accent px-6 text-base font-black text-white sm:w-auto">
                        Tampilkan hasil rekomendasi
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.75 12h14.5m-6-6 6 6-6 6"/>
                        </svg>
                    </button>
                    <p class="mt-3 max-w-xl text-sm leading-5 text-slate-600">Diskon yang tampil adalah hasil rekomendasi sistem, bukan potongan otomatis saat checkout.</p>
                </div>
            </form>

            <details class="mt-6 border-t border-line pt-4">
                <summary class="cursor-pointer text-sm font-semibold text-accent">Gunakan contoh data</summary>
                <p class="mt-2 text-sm leading-5 text-slate-600">Contoh ini hanya mengisi angka belanja dan transaksi. Kode responden tetap perlu diisi sendiri.</p>
                <p id="fuzzy-example-status" class="mt-2 text-sm text-slate-600" aria-live="polite"></p>
                <div class="mt-3 grid gap-2 sm:grid-cols-3">
                    @foreach ($contoh as $sampel)
                        <button type="button"
                                data-fuzzy-example
                                data-label="{{ $sampel['label'] }}"
                                data-spend="{{ number_format($sampel['total_belanja'], 2, '.', '') }}"
                                data-frequency="{{ $sampel['frekuensi'] }}"
                                class="flex min-h-14 flex-col items-start justify-center rounded-lg border border-line bg-canvas px-3 py-2 text-left transition-colors hover:border-accent hover:bg-accent-soft focus-visible:outline-accent">
                            <span class="text-sm font-semibold text-ink">{{ $sampel['label'] }}</span>
                            <span class="mt-0.5 text-xs text-slate-600">Rp{{ number_format($sampel['total_belanja'], 0, ',', '.') }} · {{ number_format($sampel['frekuensi']) }} kali</span>
                        </button>
                    @endforeach
                </div>
            </details>
        </section>

        <aside aria-labelledby="tiers-heading">
            <section class="surface-card--accent flex h-full flex-col p-5 sm:p-8" aria-labelledby="tiers-heading">
                <h2 id="tiers-heading" class="text-2xl font-semibold tracking-[-0.04em]">Tingkat Promo</h2>
                <p class="mt-1 text-sm leading-5 text-white/75">Kategori mengikuti nilai diskon yang paling dekat dengan hasil perhitungan.</p>
                <dl class="mt-4 divide-y divide-white/20 border-y border-white/20">
                    @foreach ([
                        'Tidak Layak' => $pengaturan->diskon_z0,
                        'Diskon Reguler' => $pengaturan->diskon_z1,
                        'Diskon Khusus' => $pengaturan->diskon_z2,
                        'Diskon VIP' => $pengaturan->diskon_z3,
                    ] as $kategori => $nilai)
                        <div @class([
                            'flex min-h-12 items-center justify-between gap-3 px-3 py-2',
                            'bg-promo' => $kategori === 'Diskon VIP',
                        ])>
                            <dt @class([
                                'text-sm font-medium',
                                'text-ink' => $kategori === 'Diskon VIP',
                                'text-white/90' => $kategori !== 'Diskon VIP',
                            ])>{{ $kategori }}</dt>
                            <dd @class([
                                'text-lg font-bold tabular-nums tracking-[-0.03em]',
                                'text-ink' => $kategori === 'Diskon VIP',
                                'text-white' => $kategori !== 'Diskon VIP',
                            ])>{{ number_format((float) $nilai, 0, ',', '.') }}%</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="mt-4 border-l-2 border-promo pl-3 text-sm leading-6 text-white/90">Pelanggan layak mendapat promo jika hasil rekomendasi mencapai <strong class="text-white">{{ number_format(\App\Services\FuzzyService::AMBANG_DISKON, 0, ',', '.') }}%</strong> atau lebih.</p>

                <details class="mt-5 border-t border-white/20 pt-3">
                    <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-white">Apa yang Dinilai?</summary>
                    <div class="mt-4 space-y-5">
                        <div>
                            <h4 class="text-sm font-semibold text-white">Total belanja bulanan</h4>
                            <dl class="mt-2 space-y-1.5 text-sm">
                                <div class="flex justify-between gap-3"><dt class="text-white/70">Sedikit sampai</dt><dd class="font-medium tabular-nums text-white">Rp{{ number_format((float) $pengaturan->belanja_min, 0, ',', '.') }}</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-white/70">Sedang paling pas di</dt><dd class="font-medium tabular-nums text-white">Rp{{ number_format((float) $pengaturan->belanja_mid, 0, ',', '.') }}</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-white/70">Banyak mulai dari</dt><dd class="font-medium tabular-nums text-white">Rp{{ number_format((float) $pengaturan->belanja_max, 0, ',', '.') }}</dd></div>
                            </dl>
                        </div>
                        <div class="border-t border-white/20 pt-4">
                            <h4 class="text-sm font-semibold text-white">Frekuensi transaksi</h4>
                            <dl class="mt-2 space-y-1.5 text-sm">
                                <div class="flex justify-between gap-3"><dt class="text-white/70">Jarang sampai</dt><dd class="font-medium tabular-nums text-white">{{ number_format((int) $pengaturan->frekuensi_min) }} kali</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-white/70">Cukup paling pas di</dt><dd class="font-medium tabular-nums text-white">{{ number_format((int) $pengaturan->frekuensi_mid) }} kali</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-white/70">Sering mulai dari</dt><dd class="font-medium tabular-nums text-white">{{ number_format((int) $pengaturan->frekuensi_max) }} kali</dd></div>
                            </dl>
                        </div>
                    </div>
                </details>
                <a href="{{ route('aturan.index') }}" class="mt-auto inline-flex min-h-11 items-center gap-2 pt-5 text-sm font-semibold text-promo underline decoration-promo underline-offset-4 hover:text-white">
                    Lihat metode & aturan <span aria-hidden="true">→</span>
                </a>
            </section>
        </aside>
    </div>
@endsection
