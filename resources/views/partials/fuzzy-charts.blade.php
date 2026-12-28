@foreach ($grafik as [$judul, $himpunan, $nilai, $ujung])
    @php
        $labelHimpunan = str_contains(mb_strtolower($judul), 'belanja')
            ? ['sedikit' => 'Rendah', 'sedang' => 'Menengah', 'banyak' => 'Tinggi']
            : ['jarang' => 'Jarang', 'cukup' => 'Sedang', 'sering' => 'Sering'];
    @endphp
    <section class="panel chart-panel" aria-labelledby="chart-heading-{{ $loop->index }}">
        <h2 id="chart-heading-{{ $loop->index }}">{{ $judul }}</h2>
        <p class="chart-panel__value">Nilai pelanggan: {{ number_format($nilai, 2, ',', '.') }}</p>
        <svg class="chart" viewBox="0 0 640 190" role="img"
             aria-label="Kurva keanggotaan {{ strtolower($judul) }} dengan penanda nilai pelanggan">
            <path class="chart__axis" d="M38 18V150H625"/>
            <text class="chart__tick" x="15" y="24">1</text>
            <text class="chart__tick" x="15" y="153">0</text>
            <text class="chart__tick" x="36" y="169">0</text>
            <text class="chart__tick" x="590" y="169">{{ round($ujung) }}</text>
            @foreach ($himpunan as $nama => $kurva)
                @php
                    $titik = '';
                    for ($i = 0; $i <= 600; $i++) {
                        $titik .= (38 + 587 * $i / 600) . ',' . (150 - 130 * $fuzzy->mu($ujung * $i / 600, $kurva)) . ' ';
                    }
                @endphp
                <polyline class="chart__curve chart__curve--{{ ['first', 'second', 'third'][$loop->index] }}"
                          points="{{ $titik }}"/>
                <text class="chart__legend" x="{{ 52 + $loop->index * 190 }}" y="187">{{ $labelHimpunan[$nama] }}</text>
            @endforeach
            <line class="chart__marker" x1="{{ 38 + 587 * $nilai / $ujung }}"
                  x2="{{ 38 + 587 * $nilai / $ujung }}" y1="18" y2="150"/>
        </svg>
        <div class="membership-list" aria-label="Nilai keanggotaan">
            @foreach ($himpunan as $nama => $kurva)
                <div class="membership-item">
                    <span>{{ $labelHimpunan[$nama] }}</span>
                    <strong>μ = {{ number_format($fuzzy->mu($nilai, $kurva), 4, ',', '.') }}</strong>
                </div>
            @endforeach
        </div>
    </section>
@endforeach
