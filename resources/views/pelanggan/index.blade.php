@extends('layout')
@section('title', 'Pelanggan - Sistem Kelayakan Diskon')
@section('body-class', 'customer-page')
@section('isi')
<div class="page-heading page-heading--ledger">
    <h1>Data pelanggan</h1>
    <p>Catatan belanja dan kelayakan diskon pelanggan.</p>
</div>

<section class="ledger-sheet" aria-label="Daftar pelanggan">
    <div class="customer-toolbar">
        <form method="get" action="{{ route('pelanggan.index') }}" class="customer-search" role="search">
            <label class="field" for="cari">
                <span>Kode pelanggan</span>
                <input id="cari" type="search" name="cari" value="{{ $cari }}" placeholder="Cari kode pelanggan">
            </label>
            <input type="hidden" name="per_page" value="{{ $data->perPage() }}">
            <button class="button" type="submit">Cari</button>
        </form>

        <details class="quick-action quick-action--primary" @if ($errors->hasAny(['nama', 'total_belanja', 'frekuensi', 'periode'])) open @endif>
            <summary>Tambah pelanggan</summary>
            <div class="quick-action__body">
                @include('pelanggan._form', ['pelanggan' => null])
            </div>
        </details>

        <details class="quick-action quick-action--secondary" @if ($errors->has('berkas')) open @endif>
            <summary>Impor CSV</summary>
            <div class="quick-action__body">
                @include('pelanggan._import-form')
            </div>
        </details>
    </div>

    <p class="ledger-count">{{ number_format($data->total(), 0, ',', '.') }} pelanggan tercatat</p>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th scope="col">Kode</th>
                    <th scope="col">WhatsApp</th>
                    <th scope="col">Periode</th>
                    <th scope="col" class="numeric">Belanja bulanan (Rp)</th>
                    <th scope="col" class="numeric">Transaksi bulanan</th>
                    <th scope="col" class="numeric">Diskon Sugeno</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $pelanggan)
                    @php
                        $statusClass = match ($pelanggan->status_kelayakan) {
                            'BELUM LAYAK PROMO' => 'status--not-eligible',
                            'LAYAK MENDAPATKAN PROMO' => 'status--eligible',
                            default => '',
                        };
                    @endphp
                    <tr>
                        <td>{{ $pelanggan->nama }}</td>
                        <td>{{ $pelanggan->no_wa ?: '—' }}</td>
                        <td>{{ $pelanggan->periode ? \Illuminate\Support\Carbon::parse($pelanggan->periode)->format('m/Y') : '—' }}</td>
                        <td class="numeric">{{ $pelanggan->total_belanja !== null ? 'Rp'.number_format($pelanggan->total_belanja, 0, ',', '.') : '—' }}</td>
                        <td class="numeric">{{ $pelanggan->frekuensi !== null ? number_format($pelanggan->frekuensi, 0, ',', '.') : '—' }}</td>
                        <td class="numeric">{{ number_format($pelanggan->diskon, 2, ',', '.') }}%</td>
                        <td><span class="status {{ $statusClass }}">{{ $pelanggan->status_kelayakan }}</span></td>
                        <td>
                            <div class="action-group">
                                <a class="table-link" href="{{ route('pelanggan.show', $pelanggan->id) }}">Lihat</a>
                                <a class="table-link" href="{{ route('pelanggan.edit', $pelanggan->id) }}">Edit</a>
                                <form method="post" action="{{ route('pelanggan.destroy', $pelanggan->id) }}"
                                      onsubmit="return confirm('Hapus pelanggan ini? Riwayat keputusan terkait juga akan dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button--danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="empty-state" colspan="8">Tidak ada pelanggan yang cocok dengan pencarian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('pelanggan.paginasi', ['data' => $data, 'cari' => $cari])
</section>
@endsection
