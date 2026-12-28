<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class FuzzyService
{
    public function pengaturan(): object
    {
        return DB::table('pengaturan_fuzzy')->first()
            ?? throw new RuntimeException('Pengaturan fuzzy belum tersedia.');
    }

    public function himpunan(?object $pengaturan = null): array
    {
        $pengaturan ??= $this->pengaturan();
        $frekuensiMin = (float) $pengaturan->frekuensi_min;
        $frekuensiMid = (float) $pengaturan->frekuensi_mid;
        $frekuensiMax = (float) $pengaturan->frekuensi_max;
        $belanjaMin = (float) $pengaturan->belanja_min;
        $belanjaMid = (float) $pengaturan->belanja_mid;
        $belanjaMax = (float) $pengaturan->belanja_max;

        return [
            'belanja' => [
                'sedikit' => [-INF, -INF, $belanjaMin, $belanjaMid],
                'sedang' => [$belanjaMin, $belanjaMid, $belanjaMid, $belanjaMax],
                'banyak' => [$belanjaMid, $belanjaMax, INF, INF],
            ],
            'frekuensi' => [
                'jarang' => [-INF, -INF, $frekuensiMin, $frekuensiMid],
                'cukup' => [$frekuensiMin, $frekuensiMid, $frekuensiMid, $frekuensiMax],
                'sering' => [$frekuensiMid, $frekuensiMax, INF, INF],
            ],
        ];
    }

    public function mu(float $x, array $k): float
    {
        [$a, $b, $c, $d] = $k;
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

    public function fuzzifikasi(float $belanja, float $frekuensi, ?object $pengaturan = null): array
    {
        $himpunan = $this->himpunan($pengaturan);

        return [
            'belanja' => array_map(fn ($k) => $this->mu($belanja, $k), $himpunan['belanja']),
            'frekuensi' => array_map(fn ($k) => $this->mu($frekuensi, $k), $himpunan['frekuensi']),
        ];
    }

    // $aturan: baris dari tabel aturan_fuzzy
    public function inferensi(array $mu, iterable $aturan): array
    {
        $hasil = [];
        foreach ($aturan as $r) {
            $hasil[] = [
                'aturan' => $r->kondisi_belanja.' - '.$r->kondisi_frekuensi,
                'alpha' => min($mu['belanja'][$r->kondisi_belanja], $mu['frekuensi'][$r->kondisi_frekuensi]),
                'diskon' => $r->hasil_diskon,
            ];
        }

        return $hasil;
    }

    public function defuzzifikasi(array $inferensi): float
    {
        $atas = $bawah = 0;
        foreach ($inferensi as $r) {
            $atas += $r['alpha'] * $r['diskon'];
            $bawah += $r['alpha'];
        }

        return $bawah > 0 ? round($atas / $bawah, 4) : 0;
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

    public function hitung(float $belanja, float $frekuensi, iterable $aturan): array
    {
        $pengaturan = $this->pengaturan();
        $mu = $this->fuzzifikasi($belanja, $frekuensi, $pengaturan);
        $inferensi = $this->inferensi($mu, $aturan);
        $skor = $this->defuzzifikasi($inferensi);

        $diskon = round($skor, 2);
        $status = $diskon >= 5 ? 'LAYAK MENDAPATKAN PROMO' : 'BELUM LAYAK PROMO';
        $pembilang = array_sum(array_map(
            fn (array $baris): float => $baris['alpha'] * $baris['diskon'],
            $inferensi
        ));
        $penyebut = array_sum(array_column($inferensi, 'alpha'));
        $kategoriPromo = $this->kategoriPromo($diskon, $pengaturan);

        return compact('mu', 'inferensi', 'skor', 'status', 'diskon', 'kategoriPromo', 'pembilang', 'penyebut');
    }
}
