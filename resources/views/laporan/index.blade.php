@extends('layout')
@section('title', 'Laporan - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-topbar">
    <div class="page-heading">
        <h1>Laporan kelayakan diskon</h1>
        <p>Keputusan terbaru untuk setiap pelanggan, berdasarkan filter yang dipilih.</p>
    </div>
    <a class="button no-print" href="{{ route('laporan.export', request()->query()) }}">Ekspor CSV</a>
</div>

<div class="ledger-summary report-summary" aria-label="Ringkasan status kelayakan">
    @foreach (['BELUM LAYAK PROMO', 'LAYAK MENDAPATKAN PROMO'] as $status)
        <div class="ledger-summary__item">
            <span>{{ $status }}</span>
            <strong>{{ number_format($rekap[$status] ?? 0, 0, ',', '.') }}</strong>
        </div>
    @endforeach
</div>

<section class="panel">
    <form method="get" action="{{ route('laporan.index') }}" class="filter-form no-print">
        <div class="field field--wide">
            <label for="cari">Kode pelanggan</label>
            <input id="cari" name="cari" type="search" value="{{ $filters['cari'] }}" placeholder="Cari kode">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                @foreach (['BELUM LAYAK PROMO', 'LAYAK MENDAPATKAN PROMO'] as $status)
                    <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="dari">Tanggal keputusan dari</label>
            <input id="dari" name="dari" type="date" value="{{ $filters['dari'] }}">
        </div>
        <div class="field">
            <label for="sampai">Sampai tanggal</label>
            <input id="sampai" name="sampai" type="date" value="{{ $filters['sampai'] }}">
        </div>
        <button class="button" type="submit">Terapkan</button>
    </form>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Pelanggan</th>
                    <th scope="col">Periode</th>
                    <th scope="col" class="numeric">Belanja bulanan (Rp)</th>
                    <th scope="col" class="numeric">Transaksi bulanan</th>
                    <th scope="col" class="numeric">Hasil Sugeno</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="numeric">Rekomendasi diskon</th>
                    <th scope="col">Tanggal keputusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    @php
                        $statusClass = match ($item->status_kelayakan) {
                            'BELUM LAYAK PROMO' => 'status--not-eligible',
                            'LAYAK MENDAPATKAN PROMO' => 'status--eligible',
                            default => '',
                        };
                    @endphp
                    <tr>
                        <td><a href="{{ route('pelanggan.show', $item->id) }}">{{ $item->nama }}</a></td>
                        <td>{{ $item->periode ? \Illuminate\Support\Carbon::parse($item->periode)->format('m/Y') : '—' }}</td>
                        <td class="numeric">{{ $item->total_belanja !== null ? 'Rp'.number_format($item->total_belanja, 0, ',', '.') : '—' }}</td>
                        <td class="numeric">{{ $item->frekuensi !== null ? number_format($item->frekuensi, 0, ',', '.') : '—' }}</td>
                        <td class="numeric">{{ number_format($item->diskon, 2, ',', '.') }}%</td>
                        <td><span class="status {{ $statusClass }}">{{ $item->status_kelayakan }}</span></td>
                        <td class="numeric">{{ $item->diskon }}%</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td class="empty-state" colspan="8">Tidak ada data untuk filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <nav class="pagination no-print" aria-label="Navigasi halaman">
        @if ($data->previousPageUrl()) <a class="button button--secondary" href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @else <span></span> @endif
        <span class="pagination__label">Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}</span>
        @if ($data->nextPageUrl()) <a class="button button--secondary" href="{{ $data->nextPageUrl() }}">Berikutnya</a> @else <span></span> @endif
    </nav>
</section>
@endsection
