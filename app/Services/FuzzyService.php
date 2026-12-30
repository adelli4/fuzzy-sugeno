<?php

namespace App\Services;

use App\Services\Fuzzy\KurvaFuzzy;
use App\Services\Fuzzy\MesinSugeno;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Pintu masuk perhitungan Fuzzy Sugeno untuk aplikasi.
 */
class FuzzyService
{
    public const AMBANG_DISKON = 5.0;

    public const STATUS_LAYAK = 'LAYAK MENDAPATKAN PROMO';

    public const STATUS_BELUM_LAYAK = 'BELUM LAYAK PROMO';

    public function pengaturan(): object
    {
        return DB::table('pengaturan_fuzzy')->first()
            ?? throw new RuntimeException('Pengaturan fuzzy belum tersedia.');
    }

    /**
     * Hasil lengkap: input, kurva, μ, α tiap aturan, z*, diskon, status, kategori.
     *
     * @return array<string, mixed>
     */
    public function hitung(float $belanja, float $frekuensi, iterable $aturan): array
    {
        $pengaturan = $this->pengaturan();
        $kurva = new KurvaFuzzy($pengaturan);
        $hasil = (new MesinSugeno($kurva))->jalankan($belanja, $frekuensi, $aturan);
        $layak = $hasil['diskon'] >= self::AMBANG_DISKON;

        return [
            'input' => ['belanja' => $belanja, 'frekuensi' => $frekuensi],
            'himpunan' => ['belanja' => $kurva->belanja(), 'frekuensi' => $kurva->frekuensi()],
            'label' => KurvaFuzzy::LABEL,
            ...$hasil,
            'status' => $layak ? self::STATUS_LAYAK : self::STATUS_BELUM_LAYAK,
            'layak' => $layak,
            'kategoriPromo' => $this->kategoriPromo($hasil['diskon'], $pengaturan),
        ];
    }

    public function kategoriPromo(float $diskon, ?object $pengaturan = null): string
    {
        $pengaturan ??= $this->pengaturan();
        $kategori = [
            'Tidak Layak' => (float) $pengaturan->diskon_z0,
            'Diskon Reguler' => (float) $pengaturan->diskon_z1,
            'Diskon Khusus' => (float) $pengaturan->diskon_z2,
            'Diskon VIP' => (float) $pengaturan->diskon_z3,
        ];
        $kategoriTerpilih = 'Tidak Layak';
        $jarakTerdekat = INF;

        foreach ($kategori as $nama => $nilai) {
            $jarak = abs($diskon - $nilai);

            if ($jarak <= $jarakTerdekat) {
                $jarakTerdekat = $jarak;
                $kategoriTerpilih = $nama;
            }
        }

        return $kategoriTerpilih;
    }
}
