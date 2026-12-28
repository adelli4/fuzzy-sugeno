@extends('layout')
@section('isi')
@if ($hasil)
@php
    $statusClass = match ($hasil['status']) {
        'BELUM LAYAK PROMO' => 'status--not-eligible',
        'LAYAK MENDAPATKAN PROMO' => 'status--eligible',
        default => '',
    };
@endphp

<div class="page-heading page-heading--ledger">
    <h1>Lembar hitungan kelayakan</h1>
    <p>Pelanggan {{ $pelanggan->nama }}</p>
</div>

<section class="ledger-sheet ledger-section" aria-labelledby="customer-data-heading">
    <h2 class="ledger-section__heading" id="customer-data-heading">01 · Data pelanggan</h2>
    <div class="receipt__row">
        <span>Periode</span>
        <strong>{{ \Illuminate\Support\Carbon::parse($dataBulanan->periode)->format('m/Y') }}</strong>
    </div>
    <div class="receipt__row">
        <span>Kode pelanggan</span>
        <strong>{{ $pelanggan->nama }}</strong>
    </div>
    <div class="receipt__row">
        <span>WhatsApp</span>
        <strong>{{ $pelanggan->no_wa ?: 'Belum diisi' }}</strong>
    </div>
    <div class="receipt__row">
        <span>Total belanja bulanan</span>
        <strong>Rp{{ number_format($pelanggan->total_belanja, 0, ',', '.') }}</strong>
    </div>
    <div class="receipt__row">
        <span>Frekuensi transaksi bulanan</span>
        <strong>{{ number_format($pelanggan->frekuensi, 0, ',', '.') }}</strong>
    </div>
</section>

<div class="ledger-section">
    <h2 class="ledger-section__heading">02 · Kurva dan nilai keanggotaan</h2>
    @include('partials.fuzzy-charts', ['grafik' => $grafik, 'fuzzy' => $fuzzy])
</div>

<section class="ledger-sheet ledger-section" aria-labelledby="rules-heading">
    <h2 class="ledger-section__heading" id="rules-heading">03 · Aturan dan defuzzifikasi Sugeno</h2>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Aturan</th>
                    <th scope="col" class="numeric">Alpha (MIN)</th>
                    <th scope="col" class="numeric">Diskon</th>
                    <th scope="col" class="numeric">Alpha × diskon</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($hasil['inferensi'] as $r)
                    <tr>
                        <td>{{ ucwords($r['aturan']) }}</td>
                        <td class="numeric">{{ number_format($r['alpha'], 4, ',', '.') }}</td>
                        <td class="numeric">{{ $r['diskon'] }}%</td>
                        <td class="numeric">{{ number_format($r['alpha'] * $r['diskon'], 4, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @php
        $bawah = array_sum(array_column($hasil['inferensi'], 'alpha'));
        $atas = array_sum(array_map(fn ($r) => $r['alpha'] * $r['diskon'], $hasil['inferensi']));
    @endphp
    <div class="calculation">
        <span>z = Σ(alpha × diskon) / Σ(alpha)</span>
        <strong>{{ number_format($atas, 4, ',', '.') }} / {{ number_format($bawah, 4, ',', '.') }}
            = {{ number_format($hasil['skor'], 4, ',', '.') }}</strong>
    </div>
</section>

<section class="ledger-sheet ledger-section ledger-result" aria-labelledby="result-heading">
    <h2 class="ledger-section__heading" id="result-heading">04 · Hasil akhir</h2>
    <div class="receipt__row">
        <span>Rekomendasi diskon Sugeno</span>
        <strong class="receipt__score">{{ number_format($hasil['diskon'], 2, ',', '.') }}%</strong>
    </div>
    <div class="receipt__row">
        <span>Status</span>
        <strong><span class="status {{ $statusClass }}">{{ $hasil['status'] }}</span></strong>
    </div>
    @if ($dataBulanan->kode_voucher)
        <div class="receipt__row">
            <span>Kode voucher</span>
            <strong>{{ $dataBulanan->kode_voucher }}</strong>
        </div>
    @endif
    @if ($whatsappUrl)
        <a class="button whatsapp-action" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
            <i data-lucide="message-circle" aria-hidden="true"></i>
            Kirim promo melalui WhatsApp
        </a>
    @endif
</section>
@else
<div class="page-heading page-heading--ledger">
    <h1>Lembar hitungan kelayakan</h1>
    <p>Pelanggan {{ $pelanggan->nama }}</p>
</div>
    <section class="panel">
        <p>Belum ada data bulanan Rupiah untuk pelanggan ini. Impor data dengan format CSV bulanan atau perbarui data pelanggan untuk menampilkan hasil fuzzy.</p>
    </section>
@endif

<div class="back-link">
    <a class="button button--secondary" href="{{ route('pelanggan.index') }}">Kembali ke daftar pelanggan</a>
</div>
@endsection
