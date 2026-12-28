@extends('layout')
@section('title', 'Dashboard Analisis - Sistem Kelayakan Diskon')
@section('isi')
<div class="dashboard-heading">
    <div>
        <h1>Kelayakan pelanggan</h1>
        <p>Ringkasan keputusan diskon dan data belanja bulanan pelanggan.</p>
    </div>
    <form method="post" action="{{ route('dashboard.hitung') }}" class="no-print">
        @csrf
        <button class="button button--secondary" type="submit">
            <i data-lucide="refresh-cw" aria-hidden="true"></i>
            Hitung kelayakan bulan ini
        </button>
    </form>
</div>

<div class="dashboard-bento">
    <section class="panel simulator-panel" aria-labelledby="simulator-heading">
        <div class="panel-heading-row">
            <div>
                <h2 class="panel__heading" id="simulator-heading">Cek kelayakan pelanggan</h2>
                <p class="panel-copy">Geser nilai atau masukkan angka. Simulasi tidak mengubah riwayat.</p>
            </div>
        </div>

        <form class="simulator-form" id="eligibility-form" data-preview-url="{{ route('fuzzy.preview') }}">
            @csrf
            <div class="field">
                <label for="simulator-name">Nama pelanggan</label>
                <input id="simulator-name" name="nama" type="text" maxlength="100" placeholder="Contoh: Nadia Putri" autocomplete="off" required>
            </div>
            <div class="field">
                <label for="simulator-frequency">Transaksi per bulan</label>
                <div class="input-with-suffix">
                    <input id="simulator-frequency" name="frekuensi" type="number" min="0" max="100000" step="1" placeholder="5" required aria-describedby="simulator-frequency-range">
                    <span>kali</span>
                </div>
                <input id="simulator-frequency-range" class="simulator-range" type="range" min="0"
                       max="{{ max((int) $pengaturanFuzzy->frekuensi_max + 4, 8) }}" step="1" value="0"
                       aria-label="Geser frekuensi transaksi per bulan" aria-controls="simulator-frequency">
            </div>
            <div class="field">
                <label for="simulator-spend">Total belanja bulanan</label>
                <div class="input-with-prefix">
                    <span>Rp</span>
                    <input id="simulator-spend" name="total_belanja" type="number" min="0" max="9999999999.99" step="1" placeholder="850000" required aria-describedby="simulator-spend-range">
                </div>
                <input id="simulator-spend-range" class="simulator-range" type="range" min="0"
                       max="{{ max((int) ($pengaturanFuzzy->belanja_max * 1.5), 1200000) }}" step="10000" value="0"
                       aria-label="Geser total belanja bulanan" aria-controls="simulator-spend">
            </div>
            <button class="button simulator-submit" type="submit">
                <i data-lucide="scan-search" aria-hidden="true"></i>
                Cek kelayakan
            </button>
        </form>

        <div class="simulator-feedback" id="simulator-feedback" role="status" aria-live="polite">
            Isi data pelanggan untuk melihat estimasi status dan diskon.
        </div>
        <div class="simulator-result" id="simulator-result" hidden>
            <div class="simulator-result__identity">
                <span class="result-avatar" aria-hidden="true"><i data-lucide="user-round"></i></span>
                <div>
                    <strong id="simulator-result-name"></strong>
                </div>
            </div>
            <div class="simulator-result__metric">
                <span>Hasil Sugeno</span>
                <strong class="tabular-nums" id="simulator-result-score"></strong>
            </div>
            <div class="simulator-result__metric">
                <span>Status</span>
                <strong id="simulator-result-status"></strong>
            </div>
            <div class="simulator-result__metric">
                <span>Diskon</span>
                <strong class="tabular-nums" id="simulator-result-discount"></strong>
            </div>
        </div>
        <div class="simulator-error" id="simulator-error" role="alert" hidden></div>
    </section>

    <div class="dashboard-metrics">
        <section class="panel metric-card metric-card--count" aria-labelledby="metric-customers">
            <p id="metric-customers">Total pelanggan</p>
            <strong class="metric-card__value tabular-nums">{{ number_format($jumlahPelanggan, 0, ',', '.') }}</strong>
            <span class="metric-card__note">{{ number_format($jumlahTerhitung, 0, ',', '.') }} sudah dianalisis</span>
        </section>

        <section class="panel metric-card metric-card--eligible" aria-labelledby="metric-eligible">
            <p id="metric-eligible">Pelanggan layak promo</p>
            <div class="metric-inline-value">
                <strong class="metric-card__value tabular-nums">{{ number_format($persentaseLayak, 1, ',', '.') }}%</strong>
                <span class="metric-inline-count tabular-nums">{{ number_format($jumlahLayak, 0, ',', '.') }} pelanggan</span>
            </div>
            <div class="metric-progress" role="img" aria-label="{{ number_format($persentaseLayak, 1, ',', '.') }} persen pelanggan layak">
                <span style="width: {{ min($persentaseLayak, 100) }}%"></span>
            </div>
        </section>

        <section class="panel metric-card metric-card--spend" aria-labelledby="metric-average">
            <p id="metric-average">Rata-rata diskon</p>
            <strong class="metric-card__value tabular-nums">{{ number_format($rataRataDiskon, 2, ',', '.') }}%</strong>
            <span class="metric-card__note">Dari keputusan terbaru pelanggan</span>
        </section>

        <section class="panel metric-card metric-card--transactions" aria-labelledby="metric-transactions">
            <p id="metric-transactions">Transaksi tercatat</p>
            <strong class="metric-card__value tabular-nums">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong>
            <span class="metric-card__note">Semua periode</span>
        </section>
    </div>
</div>

<section class="panel distribution-panel" aria-labelledby="distribution-heading">
    <div class="panel-heading-row">
        <div>
            <h2 class="panel__heading" id="distribution-heading">Distribusi kategori promo</h2>
            <p class="panel-copy">Setiap hasil dikelompokkan ke konstanta diskon terdekat.</p>
        </div>
    </div>
    <div class="distribution-chart">
        <canvas id="promotion-distribution-chart"
                data-labels="{{ json_encode(array_keys($kategoriPromo), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"
                data-values="{{ json_encode(array_values($kategoriPromo)) }}"
                role="img"
                aria-label="Grafik jumlah pelanggan menurut kategori promo"></canvas>
    </div>
    <ul class="distribution-summary">
        @foreach ($kategoriPromo as $kategori => $jumlah)
            <li><span>{{ $kategori }}</span><strong class="tabular-nums">{{ number_format($jumlah, 0, ',', '.') }}</strong></li>
        @endforeach
    </ul>
</section>

<section class="panel evaluation-panel" aria-labelledby="evaluation-heading">
    <div class="evaluation-header">
        <div>
            <h2 class="panel__heading" id="evaluation-heading">Evaluasi kelayakan</h2>
            <p class="panel-copy">Menampilkan keputusan terbaru untuk setiap pelanggan.</p>
        </div>
        <form method="get" action="{{ route('dashboard') }}" class="table-search">
            <i data-lucide="search" aria-hidden="true"></i>
            <label class="visually-hidden" for="table-search">Cari nama atau ID pelanggan</label>
            <input id="table-search" name="cari" type="search" value="{{ $filters['cari'] }}" placeholder="Cari nama atau ID...">
            @if ($filters['status'] !== '')
                <input type="hidden" name="status" value="{{ $filters['status'] }}">
            @endif
            <button class="button button--secondary" type="submit">Cari</button>
        </form>
    </div>

    @php
        $statusTabs = [
            '' => 'Semua',
            'LAYAK MENDAPATKAN PROMO' => 'Layak promo',
            'BELUM LAYAK PROMO' => 'Belum layak promo',
            'belum_dihitung' => 'Belum dihitung',
        ];
    @endphp
    <nav class="status-tabs" aria-label="Filter status kelayakan">
        @foreach ($statusTabs as $statusValue => $label)
            <a href="{{ route('dashboard', array_filter(['status' => $statusValue, 'cari' => $filters['cari'] ?: null], fn ($value): bool => $value !== null)) }}"
                @if ($filters['status'] === $statusValue) aria-current="page" @endif>
                {{ $label }}
                @if ($filters['status'] === $statusValue)
                    <span class="tab-count tabular-nums">{{ number_format($evaluasi->total(), 0, ',', '.') }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="table-wrap evaluation-table-wrap">
        <table class="data-table evaluation-table">
            <thead>
                <tr>
                    <th scope="col">Pelanggan</th>
                    <th scope="col">Periode</th>
                    <th scope="col">Transaksi bulanan</th>
                    <th scope="col" class="numeric">Belanja bulanan (Rp)</th>
                    <th scope="col" class="numeric">Hasil Sugeno</th>
                    <th scope="col">Status promo &amp; rekomendasi</th>
                    <th scope="col"><span class="visually-hidden">Rincian</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($evaluasi as $item)
                    @php
                        $statusClass = match ($item->status_kelayakan) {
                            'LAYAK MENDAPATKAN PROMO' => 'status-badge--eligible',
                            'BELUM LAYAK PROMO' => 'status-badge--not-eligible',
                            default => 'status-badge--pending',
                        };
                        $frequencyProgress = $frekuensiTertinggi > 0
                            ? min(($item->frekuensi / $frekuensiTertinggi) * 100, 100)
                            : 0;
                    @endphp
                    <tr>
                        <td>
                            <div class="customer-cell">
                                <span class="customer-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($item->nama, 0, 1)) }}</span>
                                <span class="customer-cell__text">
                                    <a href="{{ route('pelanggan.show', $item->id) }}">{{ $item->nama }}</a>
                                    <small class="tabular-nums">ID {{ str_pad((string) $item->id, 4, '0', STR_PAD_LEFT) }}</small>
                                </span>
                            </div>
                        </td>
                        <td>{{ $item->periode ? \Illuminate\Support\Carbon::parse($item->periode)->format('m/Y') : '—' }}</td>
                        <td>
                            <div class="frequency-cell">
                                <span class="tabular-nums">{{ $item->frekuensi !== null ? number_format($item->frekuensi, 0, ',', '.') : '—' }} kali</span>
                                <span class="frequency-track" role="img" aria-label="Relatif terhadap frekuensi tertinggi">
                                    <span style="width: {{ $frequencyProgress }}%"></span>
                                </span>
                            </div>
                        </td>
                        <td class="numeric tabular-nums">{{ $item->total_belanja !== null ? 'Rp'.number_format($item->total_belanja, 0, ',', '.') : '—' }}</td>
                        <td class="numeric tabular-nums">
                            @if ($item->total_belanja !== null)
                                {{ number_format($item->nilai_fuzzy, 2, ',', '.') }}%
                        @else
                                <span class="muted-value">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge {{ $statusClass }}">
                                <span></span>
                                @if ($item->keputusan_id !== null)
                                    {{ $item->kategori_promo }} · {{ number_format($item->diskon, 2, ',', '.') }}%
                                @else
                                    Belum dihitung
                                @endif
                            </span>
                        </td>
                        <td class="evaluation-action">
                            @if (isset($item->perhitungan))
                                <button
                                    class="button button--quiet detail-trigger"
                                    type="button"
                                    data-customer="{{ json_encode([
                                        'id' => $item->id,
                                        'nama' => $item->nama,
                                        'total_belanja' => (float) $item->total_belanja,
                                        'frekuensi' => $item->frekuensi,
                                        'skor' => (float) $item->nilai_fuzzy,
                                        'status' => $item->status_kelayakan,
                                        'diskon' => $item->diskon,
                                        'perhitungan' => $item->perhitungan,
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"
                                >
                                    Rincian
                                    <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                                </button>
                            @elseif ($item->whatsapp_url ?? null)
                                <a class="button button--quiet" href="{{ $item->whatsapp_url }}" target="_blank" rel="noopener noreferrer">
                                    <i data-lucide="message-circle" aria-hidden="true"></i>
                                    WA
                                </a>
                            @else
                                <span class="muted-value">—</span>
                            @endif
                            @if (($item->whatsapp_url ?? null) && isset($item->perhitungan))
                                <a class="button button--quiet" href="{{ $item->whatsapp_url }}" target="_blank" rel="noopener noreferrer" aria-label="Kirim promo WhatsApp ke {{ $item->nama }}">
                                    <i data-lucide="message-circle" aria-hidden="true"></i>
                                    WA
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty-state" colspan="7">
                            <span>Tidak ada pelanggan yang cocok dengan pencarian ini.</span>
                            <a href="{{ route('dashboard') }}">Hapus filter</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span class="table-footer__summary">
            Menampilkan <strong class="tabular-nums">{{ $evaluasi->firstItem() ?? 0 }}–{{ $evaluasi->lastItem() ?? 0 }}</strong>
            dari <strong class="tabular-nums">{{ number_format($evaluasi->total(), 0, ',', '.') }}</strong> pelanggan
        </span>
        <nav class="pagination" aria-label="Navigasi halaman evaluasi">
            @if ($evaluasi->previousPageUrl())
                <a class="pagination-button" href="{{ $evaluasi->previousPageUrl() }}" aria-label="Halaman sebelumnya">
                    <i data-lucide="chevron-left" aria-hidden="true"></i>
                </a>
            @else
                <span class="pagination-button pagination-button--disabled" aria-hidden="true"><i data-lucide="chevron-left"></i></span>
            @endif
            <span>Halaman <strong class="tabular-nums">{{ $evaluasi->currentPage() }}</strong> dari <strong class="tabular-nums">{{ $evaluasi->lastPage() }}</strong></span>
            @if ($evaluasi->nextPageUrl())
                <a class="pagination-button" href="{{ $evaluasi->nextPageUrl() }}" aria-label="Halaman berikutnya">
                    <i data-lucide="chevron-right" aria-hidden="true"></i>
                </a>
            @else
                <span class="pagination-button pagination-button--disabled" aria-hidden="true"><i data-lucide="chevron-right"></i></span>
            @endif
        </nav>
    </div>
</section>

<dialog class="detail-dialog" id="customer-detail" aria-labelledby="detail-title">
    <div class="detail-dialog__header">
        <div>
            <h2 id="detail-title">Perhitungan kelayakan</h2>
        </div>
        <button class="icon-button" type="button" data-close-dialog aria-label="Tutup rincian">
            <i data-lucide="x" aria-hidden="true"></i>
        </button>
    </div>
    <div class="detail-dialog__body">
        <div class="detail-customer">
            <span class="customer-avatar" id="detail-avatar" aria-hidden="true"></span>
            <div><strong id="detail-name"></strong><small id="detail-id"></small></div>
        </div>
        <div class="detail-summary" id="detail-summary"></div>
        <div class="detail-inputs" id="detail-inputs"></div>
        <section class="detail-membership" aria-labelledby="membership-title">
            <h3 id="membership-title">Derajat keanggotaan (μ)</h3>
            <div class="detail-membership__values" id="detail-membership-values"></div>
        </section>
        <div class="detail-inference">
            <div>
                <h3>Rincian aturan Sugeno</h3>
                <p>Derajat aktivasi tiap aturan berdasarkan data pelanggan saat ini.</p>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Aturan</th><th class="numeric">Aktivasi</th><th class="numeric">Konsekuen</th></tr></thead>
                    <tbody id="detail-inference-rows"></tbody>
                </table>
            </div>
        </div>
        <div class="calculation detail-calculation">
            <div><span>Pembilang Σ(α × z)</span><strong id="detail-numerator"></strong></div>
            <div><span>Penyebut Σ(α)</span><strong id="detail-denominator"></strong></div>
            <div><span>Hasil akhir</span><strong id="detail-weighted-average"></strong></div>
        </div>
    </div>
</dialog>
@endsection
