<?php

namespace App\Services\Fuzzy;

/**
 * Inferensi Fuzzy Sugeno orde 0: fuzzifikasi, evaluasi aturan, defuzzifikasi.
 */
class MesinSugeno
{
    public function __construct(private readonly KurvaFuzzy $kurva) {}

    /**
     * Derajat keanggotaan setiap himpunan untuk satu nilai input.
     *
     * @param  array<string, array{0: float, 1: float, 2: float, 3: float}>  $himpunan
     * @return array<string, float>
     */
    public function fuzzifikasi(float $x, array $himpunan): array
    {
        $hasil = [];

        foreach ($himpunan as $nama => $kurva) {
            $hasil[$nama] = $this->kurva->derajat($x, $kurva);
        }

        return $hasil;
    }

    /**
     * Evaluasi tiap aturan IF ... AND ... THEN z (operasi AND = MIN).
     *
     * @param  array<string, float>  $muBelanja
     * @param  array<string, float>  $muFrekuensi
     * @return list<array<string, mixed>>
     */
    public function inferensi(array $muBelanja, array $muFrekuensi, iterable $aturan): array
    {
        $baris = [];
        $urutan = 0;

        foreach ($aturan as $rule) {
            $urutan++;
            $muBelanjaAturan = $muBelanja[$rule->kondisi_belanja] ?? 0.0;
            $muFrekuensiAturan = $muFrekuensi[$rule->kondisi_frekuensi] ?? 0.0;
            $alpha = min($muBelanjaAturan, $muFrekuensiAturan);
            $z = (float) $rule->hasil_diskon;

            $baris[] = [
                'kode' => 'R'.str_pad((string) $urutan, 2, '0', STR_PAD_LEFT),
                'kondisi_belanja' => $rule->kondisi_belanja,
                'kondisi_frekuensi' => $rule->kondisi_frekuensi,
                'label_belanja' => $this->kurva->label('belanja', $rule->kondisi_belanja),
                'label_frekuensi' => $this->kurva->label('frekuensi', $rule->kondisi_frekuensi),
                'mu_belanja' => $muBelanjaAturan,
                'mu_frekuensi' => $muFrekuensiAturan,
                'alpha' => $alpha,
                'z' => $z,
                'kontribusi' => $alpha * $z,
                'aktif' => $alpha > 0.0,
            ];
        }

        return $baris;
    }

    /**
     * Defuzzifikasi rata-rata berbobot: z* = Σ(α · z) / Σα.
     *
     * @param  list<array<string, mixed>>  $inferensi
     * @return array{pembilang: float, penyebut: float, skor: float}
     */
    public function defuzzifikasi(array $inferensi): array
    {
        $pembilang = 0.0;
        $penyebut = 0.0;

        foreach ($inferensi as $baris) {
            $pembilang += (float) $baris['kontribusi'];
            $penyebut += (float) $baris['alpha'];
        }

        return [
            'pembilang' => $pembilang,
            'penyebut' => $penyebut,
            'skor' => $penyebut > 0.0 ? round($pembilang / $penyebut, 4) : 0.0,
        ];
    }

    /**
     * Jalankan ketiga tahap Sugeno untuk sepasang nilai crisp.
     *
     * @return array<string, mixed>
     */
    public function jalankan(float $belanja, float $frekuensi, iterable $aturan): array
    {
        $muBelanja = $this->fuzzifikasi($belanja, $this->kurva->belanja());
        $muFrekuensi = $this->fuzzifikasi($frekuensi, $this->kurva->frekuensi());
        $inferensi = $this->inferensi($muBelanja, $muFrekuensi, $aturan);
        $defuzzifikasi = $this->defuzzifikasi($inferensi);

        return [
            'mu' => ['belanja' => $muBelanja, 'frekuensi' => $muFrekuensi],
            'inferensi' => $inferensi,
            'pembilang' => $defuzzifikasi['pembilang'],
            'penyebut' => $defuzzifikasi['penyebut'],
            'skor' => $defuzzifikasi['skor'],
            'diskon' => round($defuzzifikasi['skor'], 2),
        ];
    }
}
