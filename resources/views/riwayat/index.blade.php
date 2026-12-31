@extends('layouts.app')

@section('title', 'Riwayat Keputusan · PromoPas')
@section('page-heading', 'Riwayat Keputusan')

@section('content')
    <div class="mb-7 border-[3px] border-ink bg-promo p-5 md:p-7" style="box-shadow: 8px 8px 0 #171717;">
        <h1 class="text-3xl font-black tracking-[-0.055em] sm:text-5xl">Riwayat Keputusan</h1>
        <p class="mt-3 max-w-3xl text-sm font-semibold leading-6 text-ink sm:text-base">Tinjau hasil rekomendasi diskon yang tersimpan, beserta kategori promo dan status kelayakan.</p>
    </div>

    <section data-scroll-reveal class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-3" aria-label="Ringkasan keputusan">
        <div class="border-[3px] border-ink bg-white p-4 sm:p-5" style="box-shadow: 5px 5px 0 #171717;">
            <p class="text-xs font-black uppercase text-slate-600">Total perhitungan</p>
            <p class="mt-2 tabular-nums text-4xl font-black tracking-[-0.06em]">{{ number_format((int) $ringkasan['total'], 0, ',', '.') }}</p>
        </div>
        <div class="border-[3px] border-ink bg-accent-soft p-4 sm:p-5" style="box-shadow: 5px 5px 0 #171717;">
            <p class="text-xs font-black uppercase text-slate-700">Hasil layak</p>
            <p class="mt-2 tabular-nums text-4xl font-black tracking-[-0.06em]">{{ number_format((int) $ringkasan['layak'], 0, ',', '.') }}</p>
        </div>
        <div class="col-span-2 border-[3px] border-ink bg-accent p-4 text-white sm:p-5 md:col-span-1" style="box-shadow: 5px 5px 0 #171717;">
            <p class="text-xs font-black uppercase text-white/80">Rata-rata rekomendasi</p>
            <p class="mt-2 tabular-nums text-4xl font-black tracking-[-0.06em]">{{ number_format((float) $ringkasan['rata_diskon'], 2, ',', '.') }}%</p>
        </div>
    </section>

    <section data-scroll-reveal class="surface-card overflow-hidden" aria-labelledby="daftar-heading">
        <div class="border-b-[3px] border-ink bg-accent-soft p-5 sm:p-6">
            <h2 id="daftar-heading" class="text-2xl font-black tracking-[-0.035em]">Daftar hasil</h2>
            <form method="get" action="{{ route('riwayat.index') }}" class="mt-4 grid gap-3 sm:grid-cols-[minmax(12rem,1fr)_minmax(12rem,1fr)_auto]">
                <div>
                    <label for="cari" class="mb-1 block text-xs font-medium text-slate-700">Nama pelanggan</label>
                    <input id="cari" name="cari" type="search" value="{{ $filter['cari'] }}" placeholder="Cari nama"
                           class="min-h-11 w-full rounded-lg border border-slate-300 px-3 text-base focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                </div>
                <div>
                    <label for="status" class="mb-1 block text-xs font-medium text-slate-700">Status kelayakan</label>
                    <select id="status" name="status" class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3 text-base focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                        <option value="">Semua status</option>
                        <option value="LAYAK MENDAPATKAN PROMO" @selected($filter['status'] === 'LAYAK MENDAPATKAN PROMO')>Layak mendapatkan promo</option>
                        <option value="BELUM LAYAK PROMO" @selected($filter['status'] === 'BELUM LAYAK PROMO')>Belum layak promo</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" data-loading class="neo-button min-h-11 border-[3px] border-ink bg-accent px-4 text-sm font-black text-white">Terapkan</button>
                    @if ($filter['cari'] !== '' || $filter['status'] !== '')
                        <a href="{{ route('riwayat.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-4 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($data->isNotEmpty())
            <div class="divide-y divide-line md:hidden">
                @foreach ($data as $keputusan)
                    @php($tanggalLokal = $keputusan->formatTanggalLokal())
                    <article class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="truncate text-base font-semibold tracking-[-0.02em]">{{ $keputusan->pelanggan?->nama ?? 'Pelanggan dihapus' }}</h3>
                                <p class="mt-1 text-sm text-slate-600">{{ $tanggalLokal ?? '—' }} · {{ $keputusan->periode?->format('m/Y') ?? '—' }}</p>
                            </div>
                            @if ($keputusan->status_kelayakan === 'LAYAK MENDAPATKAN PROMO')
                                <span class="shrink-0 border border-emerald-300 bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-950">Layak</span>
                            @else
                                <span class="shrink-0 border border-amber-300 bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-950">Belum layak</span>
                            @endif
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 border-y border-line py-3">
                            <div>
                                <p class="text-xs text-slate-600">Belanja</p>
                                <p class="mt-1 truncate text-sm font-semibold tabular-nums">Rp{{ number_format((float) $keputusan->total_belanja_bulanan, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-600">Transaksi</p>
                                <p class="mt-1 text-sm font-semibold tabular-nums">{{ number_format((int) $keputusan->frekuensi_bulanan, 0, ',', '.') }} kali</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-600">Rekomendasi</p>
                                <p class="mt-1 text-lg font-bold tabular-nums tracking-[-0.04em]">{{ number_format((float) $keputusan->diskon, 2, ',', '.') }}%</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-600">Kategori promo</p>
                                <p class="mt-1 text-sm font-semibold">{{ $keputusan->kategori_promo ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-3">
                            <a href="{{ route('hitung.hasil', $keputusan) }}" class="inline-flex min-h-10 items-center text-sm font-semibold text-ink underline decoration-accent underline-offset-4">Lihat detail</a>
                            @if (auth()->user()->isAdmin())
                                <form method="post" action="{{ route('riwayat.destroy', $keputusan) }}" onsubmit="return confirm('Hapus hasil perhitungan ini dari riwayat?')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="inline-flex min-h-10 items-center px-2 text-sm font-medium text-slate-600 underline decoration-slate-300 underline-offset-4 hover:text-rose-800">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[66rem] text-left text-sm">
                    <thead class="bg-accent-soft text-xs font-semibold uppercase tracking-wide text-slate-700">
                        <tr>
                            <th scope="col" class="px-5 py-3">Tanggal</th>
                            <th scope="col" class="px-5 py-3">Pelanggan</th>
                            <th scope="col" class="px-5 py-3">Periode</th>
                            <th scope="col" class="px-5 py-3 text-right">Belanja</th>
                            <th scope="col" class="px-5 py-3 text-right">Transaksi</th>
                            <th scope="col" class="px-5 py-3 text-right">Rekomendasi</th>
                            <th scope="col" class="px-5 py-3">Kategori promo</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($data as $keputusan)
                        @php($tanggalLokal = $keputusan->formatTanggalLokal())
                        <tr class="align-middle">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $tanggalLokal ?? '—' }}</td>
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $keputusan->pelanggan?->nama ?? 'Pelanggan dihapus' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $keputusan->periode?->format('m/Y') ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums">Rp{{ number_format((float) $keputusan->total_belanja_bulanan, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ number_format((int) $keputusan->frekuensi_bulanan, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-right tabular-nums font-semibold">{{ number_format((float) $keputusan->diskon, 2, ',', '.') }}%</td>
                            <td class="px-5 py-4">{{ $keputusan->kategori_promo ?? '—' }}</td>
                            <td class="px-5 py-4">
                                @if ($keputusan->status_kelayakan === 'LAYAK MENDAPATKAN PROMO')
                                    <span class="inline-flex rounded-md border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-900">Layak</span>
                                @else
                                    <span class="inline-flex rounded-md border border-amber-300 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-950">Belum layak</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('hitung.hasil', $keputusan) }}" class="whitespace-nowrap font-medium text-ink underline decoration-accent underline-offset-4 hover:text-accent">Detail</a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="post" action="{{ route('riwayat.destroy', $keputusan) }}" onsubmit="return confirm('Hapus hasil perhitungan ini dari riwayat?')">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="whitespace-nowrap text-slate-600 underline decoration-slate-300 underline-offset-4 hover:text-rose-800">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-12 text-center">
                <p class="text-lg font-semibold tracking-[-0.02em] text-ink">Belum ada hasil yang cocok.</p>
                <p class="mt-1 text-sm text-slate-600">Coba ubah filter atau mulai perhitungan baru.</p>
                <a href="{{ route('hitung.index') }}" class="mt-4 inline-flex min-h-11 items-center bg-ink px-4 text-sm font-semibold text-white hover:bg-accent">Hitung kelayakan</a>
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-5 py-4">
            <p class="text-sm text-slate-600">Menampilkan {{ $data->firstItem() ?? 0 }}–{{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} hasil</p>
            <nav class="flex items-center gap-2" aria-label="Navigasi halaman riwayat">
                @if ($data->previousPageUrl())
                    <a href="{{ $data->previousPageUrl() }}" class="inline-flex min-h-11 items-center border border-line px-3 text-sm font-medium text-ink hover:border-ink">Sebelumnya</a>
                @endif
                <span class="text-sm text-slate-600">Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}</span>
                @if ($data->nextPageUrl())
                    <a href="{{ $data->nextPageUrl() }}" class="inline-flex min-h-11 items-center border border-line px-3 text-sm font-medium text-ink hover:border-ink">Berikutnya</a>
                @endif
            </nav>
        </div>
    </section>
@endsection
