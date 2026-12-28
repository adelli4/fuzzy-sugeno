@php
    $rentangAwal = max(1, $data->currentPage() - 2);
    $rentangAkhir = min($data->lastPage(), $data->currentPage() + 2);
    $jumlahPerHalaman = [20, 50, 100];
@endphp

<section class="customer-pagination" aria-label="Paginasi pelanggan">
    <p class="customer-pagination__summary" aria-live="polite">
        Menampilkan {{ number_format($data->firstItem() ?? 0, 0, ',', '.') }}–{{ number_format($data->lastItem() ?? 0, 0, ',', '.') }} dari {{ number_format($data->total(), 0, ',', '.') }} data
    </p>

    <div class="customer-pagination__layout">
        <nav class="customer-pagination__links" aria-label="Halaman daftar pelanggan">
            @if ($data->previousPageUrl())
                <a class="button button--secondary customer-pagination__step" href="{{ $data->previousPageUrl() }}">Sebelumnya</a>
            @else
                <span class="button button--secondary customer-pagination__step" aria-disabled="true">Sebelumnya</span>
            @endif

            @if ($rentangAwal > 1)
                <a class="customer-pagination__number" href="{{ $data->url(1) }}">1</a>
                @if ($rentangAwal > 2)
                    <span class="customer-pagination__ellipsis" aria-hidden="true">…</span>
                @endif
            @endif

            @for ($nomor = $rentangAwal; $nomor <= $rentangAkhir; $nomor++)
                @if ($nomor === $data->currentPage())
                    <span class="customer-pagination__number is-current" aria-current="page">{{ $nomor }}</span>
                @else
                    <a class="customer-pagination__number" href="{{ $data->url($nomor) }}">{{ $nomor }}</a>
                @endif
            @endfor

            @if ($rentangAkhir < $data->lastPage())
                @if ($rentangAkhir < $data->lastPage() - 1)
                    <span class="customer-pagination__ellipsis" aria-hidden="true">…</span>
                @endif
                <a class="customer-pagination__number" href="{{ $data->url($data->lastPage()) }}">{{ $data->lastPage() }}</a>
            @endif

            @if ($data->nextPageUrl())
                <a class="button button--secondary customer-pagination__step" href="{{ $data->nextPageUrl() }}">Berikutnya</a>
            @else
                <span class="button button--secondary customer-pagination__step" aria-disabled="true">Berikutnya</span>
            @endif
        </nav>

        <div class="customer-pagination__forms">
            <form method="get" action="{{ route('pelanggan.index') }}" class="customer-pagination__form">
                @if ($cari !== '')
                    <input type="hidden" name="cari" value="{{ $cari }}">
                @endif
                <label for="per_page">Per halaman</label>
                <select id="per_page" name="per_page">
                    @foreach ($jumlahPerHalaman as $jumlah)
                        <option value="{{ $jumlah }}" @selected($data->perPage() === $jumlah)>{{ $jumlah }}</option>
                    @endforeach
                </select>
                <button class="button button--secondary" type="submit">Terapkan</button>
            </form>

            <form method="get" action="{{ route('pelanggan.index') }}" class="customer-pagination__form">
                @if ($cari !== '')
                    <input type="hidden" name="cari" value="{{ $cari }}">
                @endif
                <input type="hidden" name="per_page" value="{{ $data->perPage() }}">
                <label for="page">Lompat ke</label>
                <input id="page" name="page" type="number" min="1" max="{{ $data->lastPage() }}" value="{{ $data->currentPage() }}" required>
                <button class="button button--secondary" type="submit">Buka</button>
            </form>
        </div>
    </div>
</section>
