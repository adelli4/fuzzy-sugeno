@extends('layouts.app')

@section('title', 'Hasil Rekomendasi · PromoPas')
@section('page-heading', 'Hasil Perhitungan')

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4 border-[3px] border-ink bg-promo p-5" style="box-shadow: 8px 8px 0 #171717;">
        <div>
            <h1 class="text-3xl font-black tracking-[-0.05em] sm:text-4xl">Hasil Perhitungan</h1>
            <p class="mt-2 text-sm font-semibold">Periode {{ $riwayat->periode?->format('m/Y') ?? '—' }}</p>
            <p class="mt-1 text-sm font-semibold">Pelanggan: <strong>{{ $pelanggan?->nama ?? 'Pelanggan' }}</strong></p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('hitung.index') }}" class="neo-button inline-flex min-h-11 items-center justify-center border-[3px] border-ink bg-white px-4 text-sm font-black text-ink">Hitung pelanggan lain</a>
            <a href="{{ route('riwayat.index') }}" class="neo-button inline-flex min-h-11 items-center justify-center border-[3px] border-ink bg-accent px-4 text-sm font-black text-white">Lihat riwayat</a>
        </div>
    </div>

    <section class="surface-card overflow-hidden" aria-labelledby="hasil-heading">
        <div class="grid gap-0 md:grid-cols-[minmax(0,1.4fr)_minmax(16rem,1fr)]">
            <div class="border-b-[3px] border-ink bg-ink p-6 text-white md:border-b-0 md:border-r-[3px] sm:p-9">
                <p class="text-sm font-black uppercase text-promo">Rekomendasi diskon</p>
                <p class="mt-3 tabular-nums text-[clamp(4.5rem,15vw,9rem)] font-black leading-[0.88] tracking-[-0.075em] text-promo">{{ number_format((float) $hasil['diskon'], 2, ',', '.') }}<span class="ml-1 text-[0.48em]">%</span></p>
                <p class="mt-5 max-w-xl text-sm leading-6 text-white/80">Persentase dihitung dari total belanja dan frekuensi transaksi menggunakan metode Fuzzy Sugeno orde nol.</p>
            </div>
            <div class="border-t border-line bg-accent-soft p-6 sm:p-8 md:border-l md:border-t-0">
                <h2 id="hasil-heading" class="text-xl font-semibold tracking-[-0.035em]">Status Kelayakan</h2>
                @if ($hasil['layak'])
                    <p class="mt-4 inline-flex rounded-md border border-emerald-300 bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-950">Layak mendapatkan promo</p>
                    <p class="mt-3 text-sm leading-6 text-slate-700">Nilai rekomendasi mencapai ambang kelayakan {{ number_format(\App\Services\FuzzyService::AMBANG_DISKON, 0, ',', '.') }}%.</p>
                @else
                    <p class="mt-4 inline-flex rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-950">Belum layak promo</p>
                    <p class="mt-3 text-sm leading-6 text-slate-700">Nilai rekomendasi belum mencapai ambang kelayakan {{ number_format(\App\Services\FuzzyService::AMBANG_DISKON, 0, ',', '.') }}%.</p>
                @endif
                <p class="mt-5 border-t border-line pt-4 text-sm text-slate-700">Kategori promo</p>
                <p class="mt-1 text-lg font-bold tracking-[-0.02em] text-accent">{{ $hasil['kategoriPromo'] }}</p>
                @if ($riwayat->kode_voucher)
                    <p class="mt-2 text-sm text-slate-700">Kode voucher tercatat: <strong class="font-semibold text-ink">{{ $riwayat->kode_voucher }}</strong></p>
                @endif
            </div>
        </div>

        <div class="grid border-t border-line sm:grid-cols-2">
            <div class="border-b border-line p-5 sm:border-b-0 sm:p-6">
                <p class="text-sm font-medium text-slate-600">Total belanja bulan ini</p>
                <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.04em]">Rp{{ number_format((float) $riwayat->total_belanja_bulanan, 0, ',', '.') }}</p>
            </div>
            <div class="p-5 sm:border-l sm:border-line sm:p-6">
                <p class="text-sm font-medium text-slate-600">Frekuensi transaksi bulan ini</p>
                <p class="mt-2 tabular-nums text-2xl font-semibold tracking-[-0.04em]">{{ number_format((int) $riwayat->frekuensi_bulanan, 0, ',', '.') }} kali</p>
            </div>
        </div>
    </section>

    <section class="surface-card mt-8 p-5 sm:p-8" aria-labelledby="detail-heading">
        <div class="max-w-3xl">
            <h2 id="detail-heading" class="text-2xl font-semibold tracking-[-0.045em]">Mengapa hasil ini muncul?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Sistem mengukur keanggotaan tiap input, mengaktifkan aturan yang sesuai, lalu menghitung rata-rata berbobot untuk menghasilkan nilai diskon.</p>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div>
                <h3 class="text-sm font-semibold">Kecocokan data dengan himpunan fuzzy</h3>
                <div class="mt-3 divide-y divide-line border-y border-line sm:hidden">
                    @foreach ($hasil['mu'] as $variabel => $himpunan)
                        @foreach ($himpunan as $namaHimpunan => $derajat)
                            <div class="grid grid-cols-[1fr_auto] gap-3 py-3">
                                <div>
                                    <p class="text-xs text-slate-600">{{ $variabel === 'belanja' ? 'Belanja' : 'Frekuensi' }}</p>
                                    <p class="mt-1 font-semibold">{{ $hasil['label'][$variabel][$namaHimpunan] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-slate-600">Derajat (μ)</p>
                                    <p class="mt-1 tabular-nums font-semibold">{{ number_format((float) $derajat, 4, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
                <div class="mt-3 hidden overflow-x-auto rounded-lg border border-line sm:block">
                    <table class="w-full min-w-[22rem] text-left text-sm">
                        <thead class="bg-accent-soft text-xs font-semibold uppercase tracking-wide text-slate-700">
                            <tr><th class="px-4 py-3">Variabel</th><th class="px-4 py-3">Himpunan</th><th class="px-4 py-3 text-right">Derajat (μ)</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($hasil['mu'] as $variabel => $himpunan)
                                @foreach ($himpunan as $namaHimpunan => $derajat)
                                    <tr>
                                        <td class="px-4 py-3 text-slate-700">{{ $variabel === 'belanja' ? 'Belanja' : 'Frekuensi' }}</td>
                                        <td class="px-4 py-3">{{ $hasil['label'][$variabel][$namaHimpunan] }}</td>
                                        <td class="px-4 py-3 text-right tabular-nums">{{ number_format((float) $derajat, 4, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold">Aturan yang aktif</h3>
                <div class="mt-3 divide-y divide-line border-y border-line sm:hidden">
                    @forelse ($hasil['inferensi'] as $aturan)
                        @if ($aturan['aktif'])
                            <div class="py-3">
                                <p class="text-sm font-semibold">Belanja {{ $aturan['label_belanja'] }} & frekuensi {{ $aturan['label_frekuensi'] }}</p>
                                <dl class="mt-2 grid grid-cols-2 gap-3">
                                    <div>
                                        <dt class="text-xs text-slate-600">Kekuatan (α)</dt>
                                        <dd class="mt-1 tabular-nums font-semibold">{{ number_format((float) $aturan['alpha'], 4, ',', '.') }}</dd>
                                    </div>
                                    <div class="text-right">
                                        <dt class="text-xs text-slate-600">Diskon (z)</dt>
                                        <dd class="mt-1 tabular-nums font-semibold">{{ number_format((float) $aturan['z'], 2, ',', '.') }}%</dd>
                                    </div>
                                </dl>
                            </div>
                        @endif
                    @empty
                        <p class="py-4 text-sm text-slate-600">Tidak ada aturan yang aktif untuk input ini.</p>
                    @endforelse
                </div>
                <div class="mt-3 hidden overflow-x-auto rounded-lg border border-line sm:block">
                    <table class="w-full min-w-[26rem] text-left text-sm">
                        <thead class="bg-accent-soft text-xs font-semibold uppercase tracking-wide text-slate-700">
                            <tr><th class="px-4 py-3">Kondisi aturan</th><th class="px-4 py-3 text-right">Kekuatan (α)</th><th class="px-4 py-3 text-right">Diskon (z)</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($hasil['inferensi'] as $aturan)
                                @if ($aturan['aktif'])
                                    <tr>
                                        <td class="px-4 py-3">Belanja {{ $aturan['label_belanja'] }} & frekuensi {{ $aturan['label_frekuensi'] }}</td>
                                        <td class="px-4 py-3 text-right tabular-nums">{{ number_format((float) $aturan['alpha'], 4, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-right tabular-nums">{{ number_format((float) $aturan['z'], 2, ',', '.') }}%</td>
                                    </tr>
                                @endif
                            @empty
                                <tr><td class="px-4 py-4 text-slate-600" colspan="3">Tidak ada aturan yang aktif untuk input ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <details class="mt-6 rounded-lg border border-slate-200 px-4 py-3">
            <summary class="cursor-pointer text-sm font-semibold text-slate-800">Lihat cara mendapatkan nilai akhir</summary>
            <p class="mt-3 text-sm leading-6 text-slate-600">Nilai Sugeno = jumlah (α × z) dibagi jumlah α. Pada hasil ini, pembilangnya {{ number_format((float) $hasil['pembilang'], 4, ',', '.') }} dan penyebutnya {{ number_format((float) $hasil['penyebut'], 4, ',', '.') }}. Nilai akhir dibulatkan menjadi {{ number_format((float) $hasil['diskon'], 2, ',', '.') }}%.</p>
        </details>
        <p class="mt-4 text-xs leading-5 text-slate-500">Hasil ini adalah rekomendasi sistem. Keputusan penerapan promo tetap mengikuti kebijakan pengelola toko.</p>
    </section>
@endsection
