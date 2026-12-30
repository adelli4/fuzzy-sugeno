<?php

namespace App\Services\Fuzzy;

/**
 * Definisi himpunan fuzzy (kurva trapesium) untuk dua variabel input Sugeno.
 */
class KurvaFuzzy
{
    /** @var array<string, array<string, string>> */
    public const LABEL = [
        'belanja' => ['sedikit' => 'Sedikit', 'sedang' => 'Sedang', 'banyak' => 'Banyak'],
        'frekuensi' => ['jarang' => 'Jarang', 'cukup' => 'Cukup', 'sering' => 'Sering'],
    ];

    public function __construct(private readonly object $pengaturan) {}

    /**
     * @return array<string, array{0: float, 1: float, 2: float, 3: float}>
     */
    public function belanja(): array
    {
        $min = (float) $this->pengaturan->belanja_min;
        $mid = (float) $this->pengaturan->belanja_mid;
        $max = (float) $this->pengaturan->belanja_max;

        return [
            'sedikit' => [-INF, -INF, $min, $mid],
            'sedang' => [$min, $mid, $mid, $max],
            'banyak' => [$mid, $max, INF, INF],
        ];
    }

    /**
     * @return array<string, array{0: float, 1: float, 2: float, 3: float}>
     */
    public function frekuensi(): array
    {
        $min = (float) $this->pengaturan->frekuensi_min;
        $mid = (float) $this->pengaturan->frekuensi_mid;
        $max = (float) $this->pengaturan->frekuensi_max;

        return [
            'jarang' => [-INF, -INF, $min, $mid],
            'cukup' => [$min, $mid, $mid, $max],
            'sering' => [$mid, $max, INF, INF],
        ];
    }

    /**
     * Derajat keanggotaan μ(x) untuk kurva trapesium (a, b, c, d).
     *
     * @param  array{0: float, 1: float, 2: float, 3: float}  $kurva
     */
    public function derajat(float $x, array $kurva): float
    {
        [$a, $b, $c, $d] = $kurva;

        if ($x >= $b && $x <= $c) {
            return 1.0;
        }

        if ($x > $a && $x < $b) {
            return ($x - $a) / ($b - $a);
        }

        if ($x > $c && $x < $d) {
            return ($d - $x) / ($d - $c);
        }

        return 0.0;
    }

    public function label(string $variabel, string $himpunan): string
    {
        return self::LABEL[$variabel][$himpunan] ?? ucfirst($himpunan);
    }
}
