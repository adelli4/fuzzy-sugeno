@extends('layout')
@section('title', 'Hitung Fuzzy - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-heading">
    <h1>Perhitungan Fuzzy Sugeno</h1>
    <p>Uji total belanja dan frekuensi transaksi bulanan. Simulasi ini tidak menyimpan keputusan ke data pelanggan.</p>
</div>

<section class="panel">
    <form method="post" action="{{ route('fuzzy.calculate') }}" class="form-grid fuzzy-calculator">
        @csrf
        <div class="field">
            <label for="total_belanja">Total belanja bulanan (Rp)</label>
            <input id="total_belanja" name="total_belanja" type="number" step="1" min="0"
                   value="{{ old('total_belanja', $isian['total_belanja'] ?? '') }}" required>
        </div>
        <div class="field">
            <label for="frekuensi">Frekuensi transaksi per bulan</label>
            <input id="frekuensi" name="frekuensi" type="number" min="0"
                   value="{{ old('frekuensi', $isian['frekuensi'] ?? '') }}" required>
        </div>
        <div class="form-actions">
            <button class="button" type="submit">Hitung</button>
        </div>
    </form>
</section>

@isset($hasil)
    @php
        $statusClass = match ($hasil['status']) {
            'BELUM LAYAK PROMO' => 'status--not-eligible',
            'LAYAK MENDAPATKAN PROMO' => 'status--eligible',
            default => '',
        };
        $atas = array_sum(array_map(fn ($r) => $r['alpha'] * $r['diskon'], $hasil['inferensi']));
        $bawah = array_sum(array_column($hasil['inferensi'], 'alpha'));
    @endphp
    <section class="receipt" aria-labelledby="result-heading">
        <div class="receipt__header">
            <h2 id="result-heading">Kelayakan diskon</h2>
        </div>
        <div class="receipt__body">
            <div class="receipt__row"><span>Total belanja bulanan</span><strong>Rp{{ number_format($isian['total_belanja'], 0, ',', '.') }}</strong></div>
            <div class="receipt__row"><span>Frekuensi transaksi bulanan</span><strong>{{ number_format($isian['frekuensi'], 0, ',', '.') }}</strong></div>
            <div class="receipt__total"><span>Rekomendasi diskon Sugeno</span><strong class="receipt__score">{{ number_format($hasil['diskon'], 2, ',', '.') }}%</strong></div>
            <div class="receipt__status"><span class="status {{ $statusClass }}">{{ $hasil['status'] }}</span></div>
        </div>
    </section>

    @include('partials.fuzzy-charts', ['grafik' => $grafik, 'fuzzy' => $fuzzy])

    <section class="panel">
        <h2 class="panel__heading">Rincian inferensi dan defuzzifikasi</h2>
        <p class="panel-copy">α menunjukkan kekuatan aktivasi aturan (MIN dari dua nilai keanggotaan). Hanya aturan dengan α di atas 0 yang memengaruhi skor.</p>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th scope="col">Aturan IF–THEN</th><th scope="col" class="numeric">Kekuatan α (MIN)</th><th scope="col" class="numeric">Output diskon</th><th scope="col" class="numeric">α × diskon</th></tr></thead>
                <tbody>
                    @foreach ($hasil['inferensi'] as $baris)
                        <tr>
                            <td>{{ ucwords($baris['aturan']) }}</td>
                            <td class="numeric">{{ number_format($baris['alpha'], 4, ',', '.') }}</td>
                            <td class="numeric">{{ $baris['diskon'] }}%</td>
                            <td class="numeric">{{ number_format($baris['alpha'] * $baris['diskon'], 4, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="calculation">
            <span>z = Σ(alpha × diskon) / Σ(alpha)</span>
            <strong>{{ number_format($atas, 4, ',', '.') }} / {{ number_format($bawah, 4, ',', '.') }}
                = {{ number_format($hasil['skor'], 4, ',', '.') }}</strong>
        </div>
    </section>
@endisset

<section class="panel fuzzy-explanation" aria-labelledby="fuzzy-process-heading">
    <h2 class="panel__heading" id="fuzzy-process-heading">Cara membaca hasil</h2>
    <p class="panel-copy">Model menilai seberapa cocok input dengan tiap kategori. Nilai keanggotaan (μ) berada di antara 0 dan 1.</p>
    <ol class="fuzzy-steps">
        <li>
            <h3>Fuzzifikasi</h3>
            <p>Belanja bulanan dan frekuensi transaksi bulanan dipetakan ke himpunan Rendah, Menengah, Tinggi serta Jarang, Sedang, Sering. Satu nilai dapat cocok sebagian dengan dua himpunan.</p>
        </li>
        <li>
            <h3>Inferensi</h3>
            <p>Setiap aturan IF belanja AND frekuensi THEN diskon mendapat kekuatan α = MIN(μ belanja, μ frekuensi).</p>
        </li>
        <li>
            <h3>Defuzzifikasi</h3>
            <p>Diskon tiap aturan dirata-ratakan dengan bobot α. Aturan dengan α lebih besar lebih memengaruhi skor.</p>
        </li>
    </ol>
    <p class="fuzzy-score-note"><strong>Hasil rata-rata berbobot Sugeno adalah rekomendasi persentase diskon.</strong> Status promo diberikan jika hasilnya minimal 5%.</p>
    <div class="table-wrap">
        <table class="data-table fuzzy-thresholds">
            <thead><tr><th scope="col">Rentang hasil Sugeno</th><th scope="col">Status</th><th scope="col" class="numeric">Rekomendasi diskon</th></tr></thead>
            <tbody>
                <tr><td>&lt; 5%</td><td>Belum layak promo</td><td class="numeric">Hasil Sugeno (&lt; 5%)</td></tr>
                <tr><td>≥ 5%</td><td>Layak mendapatkan promo</td><td class="numeric">Hasil Sugeno (≥ 5%)</td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
