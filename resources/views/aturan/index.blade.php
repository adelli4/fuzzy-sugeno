@extends('layouts.app')

@section('title', 'Metode & Aturan · PromoPas')
@section('page-heading', 'Metode & Aturan')

@section('content')
    <div data-scroll-reveal class="mb-7 grid gap-5 border-[3px] border-ink bg-promo p-5 md:p-7 lg:grid-cols-[minmax(0,1.1fr)_minmax(18rem,0.9fr)] lg:items-center" style="box-shadow: 8px 8px 0 #171717;">
        <h1 class="text-4xl font-black tracking-[-0.055em] sm:text-5xl">Metode dan Aturan Promo</h1>
        <p class="border-l-[3px] border-ink pl-4 text-sm font-semibold leading-7 text-ink sm:text-base">Halaman ini menjelaskan simulasi rekomendasi promo pada studi kasus toko online. Metode inferensi <strong>Fuzzy Sugeno orde nol</strong> mengolah total belanja dan jumlah transaksi bulanan melalui aturan IF-THEN untuk menghasilkan rekomendasi diskon.</p>
    </div>

    <section data-scroll-reveal class="surface-card--accent overflow-hidden" aria-labelledby="alur-heading">
        <div class="border-b border-white/15 px-5 py-5 sm:px-7">
            <h2 id="alur-heading" class="text-xl font-semibold tracking-[-0.03em] sm:text-2xl">Bagaimana sistem memberi rekomendasi?</h2>
        </div>
        <ol class="grid divide-y divide-white/15 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <li class="p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center border-2 border-ink bg-promo text-sm font-black text-ink" aria-hidden="true">1</span>
                    <h3 class="font-semibold">Isi data pelanggan</h3>
                </div>
                <p class="mt-3 text-sm leading-6 text-white/75">Masukkan total belanja dan jumlah transaksi pelanggan selama satu bulan.</p>
            </li>
            <li class="p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center border-2 border-ink bg-promo text-sm font-black text-ink" aria-hidden="true">2</span>
                    <h3 class="font-semibold">Sistem mencocokkan data</h3>
                </div>
                <p class="mt-3 text-sm leading-6 text-white/75">Total belanja dan jumlah transaksi dibandingkan dengan aturan promo yang sudah ditetapkan.</p>
            </li>
            <li class="p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center border-2 border-ink bg-promo text-sm font-black text-ink" aria-hidden="true">3</span>
                    <h3 class="font-semibold">Lihat rekomendasinya</h3>
                </div>
                <p class="mt-3 text-sm leading-6 text-white/75">Skor {{ number_format(\App\Services\FuzzyService::AMBANG_DISKON, 0, ',', '.') }}% atau lebih berarti pelanggan layak mendapat promo. Hasil ini bukan potongan otomatis saat pembayaran.</p>
            </li>
        </ol>
    </section>

    <section data-scroll-reveal class="surface-card mt-6 p-5 sm:p-7" aria-labelledby="parameter-heading">
        <div class="max-w-none">
            <h2 id="parameter-heading" class="text-2xl font-semibold tracking-[-0.045em]">Apa arti angka-angka ini?</h2>
            <p class="mt-1 text-sm leading-6 text-slate-600">Fuzzy Sugeno dipilih karena nilai belanja dan frekuensi transaksi dapat berada di antara kategori yang berdekatan. Belanja di antara Rp{{ number_format((float) $pengaturan->belanja_min, 0, ',', '.') }} dan Rp{{ number_format((float) $pengaturan->belanja_mid, 0, ',', '.') }}, misalnya, dapat memiliki derajat keanggotaan sebagai Sedikit dan Sedang sekaligus. Dengan begitu, perubahan input dinilai bertahap, bukan langsung berpindah kategori pada satu batas tegas. Frekuensi transaksi mengikuti prinsip yang sama.</p>
        </div>
        <div class="mt-6 grid gap-7 lg:grid-cols-2 lg:gap-0">
            <article class="min-w-0 border-t border-line pt-5 first:border-t-0 first:pt-0 lg:border-l lg:border-t-0 lg:pl-7 lg:pt-0 lg:first:border-l-0 lg:first:pl-0">
                <h3 class="text-base font-semibold">Total belanja bulanan</h3>
                <p class="mt-1 text-sm text-slate-600">Total uang yang dibelanjakan selama satu bulan.</p>
                <dl class="mt-4 grid divide-y divide-line border-y border-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                    <div class="py-3 sm:pr-3"><dt class="text-xs leading-5 text-slate-600">Sedikit sampai</dt><dd class="mt-1 text-sm font-semibold tabular-nums">Rp{{ number_format((float) $pengaturan->belanja_min, 0, ',', '.') }}</dd></div>
                    <div class="py-3 sm:px-3"><dt class="text-xs leading-5 text-slate-600">Sedang paling pas di</dt><dd class="mt-1 text-sm font-semibold tabular-nums">Rp{{ number_format((float) $pengaturan->belanja_mid, 0, ',', '.') }}</dd></div>
                    <div class="py-3 sm:pl-3"><dt class="text-xs leading-5 text-slate-600">Banyak mulai dari</dt><dd class="mt-1 text-sm font-semibold tabular-nums">Rp{{ number_format((float) $pengaturan->belanja_max, 0, ',', '.') }}</dd></div>
                </dl>
            </article>
            <article class="min-w-0 border-t border-line pt-5 first:border-t-0 first:pt-0 lg:border-l lg:border-t-0 lg:pl-7 lg:pt-0 lg:first:border-l-0 lg:first:pl-0">
                <h3 class="text-base font-semibold">Frekuensi transaksi bulanan</h3>
                <p class="mt-1 text-sm text-slate-600">Berapa kali pelanggan bertransaksi selama satu bulan.</p>
                <dl class="mt-4 grid divide-y divide-line border-y border-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                    <div class="py-3 sm:pr-3"><dt class="text-xs leading-5 text-slate-600">Jarang sampai</dt><dd class="mt-1 text-sm font-semibold tabular-nums">{{ number_format((int) $pengaturan->frekuensi_min) }} kali</dd></div>
                    <div class="py-3 sm:px-3"><dt class="text-xs leading-5 text-slate-600">Cukup paling pas di</dt><dd class="mt-1 text-sm font-semibold tabular-nums">{{ number_format((int) $pengaturan->frekuensi_mid) }} kali</dd></div>
                    <div class="py-3 sm:pl-3"><dt class="text-xs leading-5 text-slate-600">Sering mulai dari</dt><dd class="mt-1 text-sm font-semibold tabular-nums">{{ number_format((int) $pengaturan->frekuensi_max) }} kali</dd></div>
                </dl>
            </article>
        </div>
        <details class="mt-4 border-t border-line pt-3">
            <summary class="flex min-h-11 cursor-pointer items-center text-sm font-semibold text-accent">Lihat kurva pengelompokan</summary>
            <p class="mt-2 text-sm leading-6 text-slate-600">Di grafik, 0 berarti tidak cocok, angka 1 berarti cocok sepenuhnya, dan garis di antaranya menunjukkan kecocokan sebagian.</p>
            <div class="mt-4 grid gap-6 lg:grid-cols-2">
                @include('aturan._kurva-keanggotaan', [
                    'jenis' => 'belanja',
                    'judul' => 'total belanja bulanan',
                    'nilaiMin' => (float) $pengaturan->belanja_min,
                    'nilaiTengah' => (float) $pengaturan->belanja_mid,
                    'nilaiMaks' => (float) $pengaturan->belanja_max,
                ])
                @include('aturan._kurva-keanggotaan', [
                    'jenis' => 'frekuensi',
                    'judul' => 'frekuensi transaksi bulanan',
                    'nilaiMin' => (float) $pengaturan->frekuensi_min,
                    'nilaiTengah' => (float) $pengaturan->frekuensi_mid,
                    'nilaiMaks' => (float) $pengaturan->frekuensi_max,
                ])
            </div>
        </details>
        <p class="mt-4 border-t border-line pt-3 text-sm leading-6 text-slate-700">Ambang kelayakan promo <strong>{{ number_format(\App\Services\FuzzyService::AMBANG_DISKON, 0, ',', '.') }}%</strong> adalah asumsi kebijakan pada simulasi ini, bukan nilai baku Fuzzy Sugeno. Rekomendasi sebesar atau di atas ambang ditandai layak; di bawahnya belum layak. Untuk penerapan nyata, ambang perlu disesuaikan dengan margin, anggaran promo, dan evaluasi kampanye. Ambang ini menentukan status kelayakan, sedangkan tabel aturan menentukan besaran rekomendasi diskon.</p>
    </section>

    <section data-scroll-reveal class="surface-card mt-6 p-5 sm:p-7" aria-labelledby="aturan-heading">
        <div class="max-w-3xl">
            <h2 id="aturan-heading" class="text-2xl font-semibold tracking-[-0.045em]">Nilai diskon untuk setiap kombinasi</h2>
            <p class="mt-1 text-sm leading-6 text-slate-600">Cari kelompok belanja pada baris dan kelompok transaksi pada kolom. Angka di perpotongannya adalah diskon untuk kombinasi tersebut.</p>
        </div>
        <div class="mt-5 grid gap-3 sm:hidden">
            @foreach (['sedikit' => 'Sedikit', 'sedang' => 'Sedang', 'banyak' => 'Banyak'] as $tingkatBelanja => $labelBelanja)
                <section class="border border-line p-4" aria-label="Diskon untuk belanja {{ strtolower($labelBelanja) }}">
                    <h3 class="font-semibold">{{ $labelBelanja }}</h3>
                    <dl class="mt-3 divide-y divide-line border-y border-line">
                        @foreach (['jarang', 'cukup', 'sering'] as $tingkatFrekuensi)
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-sm text-slate-600">{{ ucfirst($tingkatFrekuensi) }}</dt>
                                <dd class="text-base font-semibold tabular-nums">{{ number_format((float) ($matriks[$tingkatBelanja][$tingkatFrekuensi] ?? 0), 0, ',', '.') }}%</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach
        </div>
        <div class="mt-5 hidden overflow-x-auto border-y border-line sm:block">
            <table class="w-full min-w-[34rem] text-left text-sm">
                <caption class="sr-only">Rekomendasi diskon berdasarkan tingkat belanja dan frekuensi transaksi</caption>
                <thead class="bg-ink text-sm font-semibold text-white">
                    <tr>
                        <th scope="col" class="px-4 py-3">Belanja bulanan</th>
                        <th scope="col" class="px-4 py-3 text-center">Frekuensi jarang</th>
                        <th scope="col" class="px-4 py-3 text-center">Frekuensi cukup</th>
                        <th scope="col" class="px-4 py-3 text-center">Frekuensi sering</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach (['sedikit' => 'Sedikit', 'sedang' => 'Sedang', 'banyak' => 'Banyak'] as $tingkatBelanja => $labelBelanja)
                        <tr>
                            <th scope="row" class="bg-accent-soft px-4 py-4 font-semibold">{{ $labelBelanja }}</th>
                            @foreach (['jarang', 'cukup', 'sering'] as $tingkatFrekuensi)
                                <td class="px-4 py-4 text-center text-base font-semibold tabular-nums">{{ number_format((float) ($matriks[$tingkatBelanja][$tingkatFrekuensi] ?? 0), 0, ',', '.') }}%</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <details class="mt-5 border-y border-line">
            <summary class="flex min-h-12 cursor-pointer items-center text-sm font-semibold text-slate-800">Bagaimana rekomendasi dihitung?</summary>
            <div class="border-t border-line py-4">
                <p class="text-sm leading-6 text-slate-600">Pada metode Fuzzy Sugeno orde nol, setiap aturan memiliki nilai diskon tetap (z). Derajat keanggotaan (μ) untuk belanja dan frekuensi transaksi diambil dari kurva di atas, dengan rentang 0 sampai 1. Kekuatan aturan (α) adalah nilai terkecil dari kedua derajat keanggotaan tersebut.</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <section class="min-w-0 border border-line bg-canvas p-4" aria-labelledby="formula-alpha-heading">
                        <h3 id="formula-alpha-heading" class="text-sm font-semibold">Kekuatan aturan</h3>
                        <p class="mt-2 text-base font-semibold leading-6 text-ink">α<sub>i</sub> = min(μ<sub>belanja,i</sub>, μ<sub>frekuensi,i</sub>)</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Artinya, kekuatan aturan ke-i mengikuti nilai keanggotaan yang lebih kecil antara kelompok belanja dan kelompok frekuensi pada aturan itu.</p>
                    </section>
                    <section class="min-w-0 border border-line bg-canvas p-4" aria-labelledby="formula-sugeno-heading">
                        <h3 id="formula-sugeno-heading" class="text-sm font-semibold">Hasil diskon (rata-rata tertimbang)</h3>
                        <p class="mt-2 text-base font-semibold leading-6 text-ink">z<sup>*</sup> = Σ<sub>i</sub>(α<sub>i</sub> × z<sub>i</sub>) / Σ<sub>i</sub>α<sub>i</sub></p>
                        <p class="mt-2 text-sm leading-6 text-slate-600">z<sub>i</sub> adalah nilai diskon tetap pada aturan ke-i, sesuai tabel kombinasi di atas. Setiap nilai diskon diberi bobot sebesar kekuatan aturannya.</p>
                    </section>
                </div>
                <p class="mt-4 text-sm leading-6 text-slate-600">Hasil z<sup>*</sup> dibulatkan menjadi dua angka desimal. Jika tidak ada aturan yang aktif (Σα<sub>i</sub> = 0), hasilnya 0%. Status kelayakan ditentukan terpisah: diskon minimal {{ number_format(\App\Services\FuzzyService::AMBANG_DISKON, 0, ',', '.') }}% berarti layak mendapat promo; di bawah itu berarti belum layak. Kategori promo adalah nilai kategori yang paling dekat dengan hasil diskon akhir. Jika jaraknya sama, sistem memilih kategori yang posisinya paling akhir pada daftar kategori.</p>
                <dl class="mt-4 grid gap-x-6 gap-y-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        'Tidak Layak' => $pengaturan->diskon_z0,
                        'Diskon Reguler' => $pengaturan->diskon_z1,
                        'Diskon Khusus' => $pengaturan->diskon_z2,
                        'Diskon VIP' => $pengaturan->diskon_z3,
                    ] as $kategori => $nilai)
                        <div class="flex items-center justify-between gap-3 border-b border-line py-2 text-sm">
                            <dt class="text-slate-600">{{ $kategori }}</dt>
                            <dd class="font-semibold tabular-nums">{{ number_format((float) $nilai, 0, ',', '.') }}%</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </details>
        <details class="border-b border-line">
            <summary class="flex min-h-12 cursor-pointer items-center text-sm font-semibold text-slate-800">Baca semua aturan</summary>
            <ol class="mt-3 divide-y divide-slate-100 text-sm">
                @foreach ($aturan as $nomor => $rule)
                    <li class="py-2 leading-6">Jika belanja pelanggan masuk kelompok <strong>{{ ['sedikit' => 'Sedikit', 'sedang' => 'Sedang', 'banyak' => 'Banyak'][$rule->kondisi_belanja] ?? $rule->kondisi_belanja }}</strong> dan transaksinya masuk kelompok <strong>{{ ['jarang' => 'Jarang', 'cukup' => 'Cukup', 'sering' => 'Sering'][$rule->kondisi_frekuensi] ?? $rule->kondisi_frekuensi }}</strong>, aturan ini memberikan rekomendasi diskon sebesar <strong>{{ number_format((float) $rule->hasil_diskon, 0, ',', '.') }}%</strong>.</li>
                @endforeach
            </ol>
        </details>
    </section>
@endsection
