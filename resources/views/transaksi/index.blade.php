@extends('layout')
@section('title', 'Transaksi - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-heading">
    <h1>Transaksi</h1>
    <p>Catat transaksi baru. Data historis dari CSV tetap berupa agregat dan tidak ditampilkan sebagai transaksi individual.</p>
</div>

<section class="panel">
    <h2 class="panel__heading">Catat transaksi</h2>
    <form id="form-transaksi" method="post" action="{{ route('transaksi.store') }}" class="form-grid">
        @csrf
        <div class="field">
            <label for="pelanggan_id">Pelanggan</label>
            <select id="pelanggan_id" name="pelanggan_id" required>
                <option value="">Pilih pelanggan</option>
                @foreach ($pelanggan as $item)
                    <option value="{{ $item->id }}" @selected(old('pelanggan_id') == $item->id)>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="jumlah">Jumlah (Rp)</label>
            <input id="jumlah" name="jumlah" type="number" step="1" min="1" value="{{ old('jumlah') }}" required>
        </div>
        <div class="field">
            <label for="tanggal">Tanggal transaksi</label>
            <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', today()->toDateString()) }}" required>
        </div>
        <div class="field">
            <label for="catatan">Catatan (opsional)</label>
            <input id="catatan" name="catatan" type="text" maxlength="255" value="{{ old('catatan') }}">
        </div>
        <div class="form-actions">
            <button class="button" type="submit">Simpan transaksi</button>
        </div>
    </form>
</section>

<section class="panel">
    <h2 class="panel__heading">Transaksi baru tercatat</h2>
    <form method="get" action="{{ route('transaksi.index') }}" class="filter-form">
        <div class="field field--wide">
            <label for="cari">Kode pelanggan</label>
            <input id="cari" name="cari" type="search" value="{{ request('cari') }}" placeholder="Cari pelanggan">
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
                    <th scope="col">Tanggal</th>
                    <th scope="col">Pelanggan</th>
                    <th scope="col" class="numeric">Jumlah (Rp)</th>
                    <th scope="col">Catatan</th>
                    <th scope="col">Dicatat oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal->format('d/m/Y') }}</td>
                        <td><a href="{{ route('pelanggan.show', $transaksi->pelanggan) }}">{{ $transaksi->pelanggan->nama }}</a></td>
                        <td class="numeric">Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $transaksi->catatan ?: '—' }}</td>
                        <td>{{ $transaksi->user?->name ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td class="empty-state" colspan="5">Belum ada transaksi baru.</td></tr>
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
