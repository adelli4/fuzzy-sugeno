<?php

namespace App\Services;

use App\Models\Pelanggan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KeputusanService
{
    public function __construct(private FuzzyService $fuzzy) {}

    public function buatBaris(
        Pelanggan $pelanggan,
        iterable $aturan,
        ?float $totalBelanjaBulanan = null,
        ?int $frekuensiBulanan = null,
        ?string $periode = null
    ): array {
        $totalBelanjaBulanan ??= (float) $pelanggan->total_belanja;
        $frekuensiBulanan ??= (int) $pelanggan->frekuensi;
        $periode = Carbon::parse($periode ?? now()->format('Y-m'))->startOfMonth()->toDateString();
        $hasil = $this->fuzzy->hitung(
            $totalBelanjaBulanan,
            (float) $frekuensiBulanan,
            $aturan
        );

        return [
            'id_pelanggan' => $pelanggan->id,
            'periode' => $periode,
            'total_belanja_bulanan' => $totalBelanjaBulanan,
            'frekuensi_bulanan' => $frekuensiBulanan,
            'nilai_fuzzy' => $hasil['skor'],
            'status_kelayakan' => $hasil['status'],
            'diskon' => $hasil['diskon'],
            'kategori_promo' => $hasil['kategoriPromo'],
            'kode_voucher' => $hasil['status'] === 'LAYAK MENDAPATKAN PROMO'
                ? 'PROMO-'.Str::upper(Str::random(14))
                : null,
            'tanggal' => now(),
        ];
    }

    public function hitungDanCatat(
        Pelanggan $pelanggan,
        iterable $aturan,
        ?float $totalBelanjaBulanan = null,
        ?int $frekuensiBulanan = null,
        ?string $periode = null
    ): array {
        $baris = $this->buatBaris($pelanggan, $aturan, $totalBelanjaBulanan, $frekuensiBulanan, $periode);
        $baris['id'] = DB::table('riwayat_keputusan')->insertGetId($baris);

        return $baris;
    }
}
