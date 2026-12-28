@extends('layout')
@section('title', 'Riwayat Keputusan - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-heading">
    <h1>Riwayat keputusan</h1>
    <p>Setiap baris adalah keputusan Sugeno yang tersimpan saat pelanggan dihitung.</p>
</div>
<section class="panel">
    <form method="get" action="{{ route('riwayat.index') }}" class="filter-form">
        <div class="field field--wide">
            <label for="cari">Kode pelanggan</label>
            <input id="cari" name="cari" type="search" value="{{ request('cari') }}" placeholder="Cari kode">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                @foreach (['BELUM LAYAK PROMO', 'LAYAK MENDAPATKAN PROMO'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="dari">Dari tanggal</label>
            <input id="dari" name="dari" type="date" value="{{ request('dari') }}">
        </div>
        <div class="field">
            <label for="sampai">Sampai tanggal</label>
            <input id="sampai" name="sampai" type="date" value="{{ request('sampai') }}">
        </div>
        <button class="button" type="submit">Filter</button>
    </form>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Tanggal keputusan</th>
                    <th scope="col">Pelanggan</th>
                    <th scope="col">Periode</th>
                    <th scope="col" class="numeric">Belanja bulanan (Rp)</th>
                    <th scope="col" class="numeric">Transaksi bulanan</th>
                    <th scope="col" class="numeric">Hasil Sugeno</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="numeric">Rekomendasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $keputusan)
                    @php
                        $statusClass = match ($keputusan->status_kelayakan) {
                            'BELUM LAYAK PROMO' => 'status--not-eligible',
                            'LAYAK MENDAPATKAN PROMO' => 'status--eligible',
                            default => '',
                        };
                    @endphp
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($keputusan->tanggal)->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('pelanggan.show', $keputusan->id_pelanggan) }}">{{ $keputusan->nama }}</a></td>
                        <td>{{ $keputusan->periode ? \Illuminate\Support\Carbon::parse($keputusan->periode)->format('m/Y') : '—' }}</td>
                        <td class="numeric">{{ $keputusan->total_belanja !== null ? 'Rp'.number_format($keputusan->total_belanja, 0, ',', '.') : '—' }}</td>
                        <td class="numeric">{{ $keputusan->frekuensi !== null ? number_format($keputusan->frekuensi, 0, ',', '.') : '—' }}</td>
                        <td class="numeric">{{ number_format($keputusan->diskon, 2, ',', '.') }}%</td>
                        <td><span class="status {{ $statusClass }}">{{ $keputusan->status_kelayakan }}</span></td>
                        <td class="numeric">{{ $keputusan->diskon }}%</td>
                    </tr>
                @empty
                    <tr><td class="empty-state" colspan="8">Tidak ada riwayat yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <nav class="pagination" aria-label="Navigasi halaman">
        @if ($data->previousPageUrl()) <a class="button button--secondary" href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @else <span></span> @endif
        <span class="pagination__label">Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}</span>
        @if ($data->nextPageUrl()) <a class="button button--secondary" href="{{ $data->nextPageUrl() }}">Berikutnya</a> @else <span></span> @endif
    </nav>
</section>
@endsection
