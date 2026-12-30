@php
    $jarakMinTengah = $nilaiTengah - $nilaiMin;
    $jarakTengahMaks = $nilaiMaks - $nilaiTengah;
    $domainAwal = $nilaiMin - $jarakMinTengah;
    $domainAkhir = $nilaiMaks + $jarakTengahMaks;
    $rentangPlot = 292;
    $skala = $rentangPlot / ($domainAkhir - $domainAwal);
    $xMin = 44 + (($nilaiMin - $domainAwal) * $skala);
    $xTengah = 44 + (($nilaiTengah - $domainAwal) * $skala);
    $xMaks = 44 + (($nilaiMaks - $domainAwal) * $skala);
    $xMinSvg = number_format($xMin, 2, '.', '');
    $xTengahSvg = number_format($xTengah, 2, '.', '');
    $xMaksSvg = number_format($xMaks, 2, '.', '');
    $labelRendah = $jenis === 'belanja' ? 'Sedikit' : 'Jarang';
    $labelTengah = $jenis === 'belanja' ? 'Sedang' : 'Cukup';
    $labelTinggi = $jenis === 'belanja' ? 'Banyak' : 'Sering';
    $judulId = 'kurva-'.$jenis.'-judul';
    $deskripsiId = 'kurva-'.$jenis.'-deskripsi';
@endphp

<figure class="mt-5" aria-labelledby="{{ $judulId }}">
    <figcaption id="{{ $judulId }}" class="text-sm font-semibold">Kurva {{ strtolower($judul) }}</figcaption>
    <p id="{{ $deskripsiId }}" class="mt-1 text-sm leading-6 text-slate-600">
        Garis menunjukkan seberapa sesuai data dengan tiap kelompok. Angka 1 berarti paling sesuai, angka 0 berarti tidak sesuai; nilai di antaranya berarti sebagian sesuai.
    </p>
    <svg class="mt-3 h-auto w-full" viewBox="0 0 360 128" role="img" aria-labelledby="{{ $judulId }} {{ $deskripsiId }}">
        <line x1="44" y1="20" x2="44" y2="94" class="stroke-slate-400" stroke-width="1" />
        <line x1="44" y1="94" x2="336" y2="94" class="stroke-slate-400" stroke-width="1" />
        <line x1="44" y1="20" x2="336" y2="20" class="stroke-slate-200" stroke-width="1" />
        <line x1="{{ $xMinSvg }}" y1="20" x2="{{ $xMinSvg }}" y2="94" class="stroke-slate-300" stroke-width="1" stroke-dasharray="3 4" />
        <line x1="{{ $xTengahSvg }}" y1="20" x2="{{ $xTengahSvg }}" y2="94" class="stroke-slate-300" stroke-width="1" stroke-dasharray="3 4" />
        <line x1="{{ $xMaksSvg }}" y1="20" x2="{{ $xMaksSvg }}" y2="94" class="stroke-slate-300" stroke-width="1" stroke-dasharray="3 4" />
        <path d="M 44 20 H {{ $xMinSvg }} L {{ $xTengahSvg }} 94 H 336" class="stroke-accent" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M 44 94 H {{ $xMinSvg }} L {{ $xTengahSvg }} 20 L {{ $xMaksSvg }} 94 H 336" class="stroke-slate-600" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="5 4" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M 44 94 H {{ $xTengahSvg }} L {{ $xMaksSvg }} 20 H 336" class="stroke-ink" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="9 4" stroke-linecap="round" stroke-linejoin="round" />
        <text x="24" y="24" class="fill-slate-600" font-size="11" text-anchor="middle">1</text>
        <text x="24" y="98" class="fill-slate-600" font-size="11" text-anchor="middle">0</text>
        <text x="{{ $xMinSvg }}" y="113" class="fill-slate-600" font-size="10" text-anchor="middle">pertama</text>
        <text x="{{ $xTengahSvg }}" y="113" class="fill-slate-600" font-size="10" text-anchor="middle">tengah</text>
        <text x="{{ $xMaksSvg }}" y="113" class="fill-slate-600" font-size="10" text-anchor="middle">terakhir</text>
    </svg>
    <ul class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-700" aria-label="Keterangan kurva">
        <li class="inline-flex items-center gap-2"><span class="w-6 border-t-2 border-accent" aria-hidden="true"></span>{{ $labelRendah }}</li>
        <li class="inline-flex items-center gap-2"><span class="w-6 border-t-2 border-dashed border-slate-600" aria-hidden="true"></span>{{ $labelTengah }}</li>
        <li class="inline-flex items-center gap-2"><span class="w-6 border-t-2 border-dashed border-ink" aria-hidden="true"></span>{{ $labelTinggi }}</li>
    </ul>
</figure>
