<?php

namespace App\Http\Controllers;

use App\Services\FuzzyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class PengaturanController extends Controller
{
    public function index(FuzzyService $fuzzy): View
    {
        $pengaturan = $fuzzy->pengaturan();
        $himpunan = [
            [
                'nama' => 'Total belanja bulanan (Rupiah)',
                'fungsi' => $fuzzy->himpunan($pengaturan)['belanja'],
                'label' => ['sedikit' => 'Rendah', 'sedang' => 'Menengah', 'banyak' => 'Tinggi'],
            ],
            [
                'nama' => 'Frekuensi transaksi per bulan',
                'fungsi' => $fuzzy->himpunan($pengaturan)['frekuensi'],
                'label' => ['jarang' => 'Jarang', 'cukup' => 'Sedang', 'sering' => 'Sering'],
            ],
        ];
        $aturan = DB::table('aturan_fuzzy')->orderBy('id')->get();
        $aturanByCombination = $aturan->keyBy(
            fn ($baris) => $baris->kondisi_belanja.'|'.$baris->kondisi_frekuensi
        );
        $kategoriBelanja = [
            'sedikit' => 'Rendah',
            'sedang' => 'Menengah',
            'banyak' => 'Tinggi',
        ];
        $kategoriFrekuensi = [
            'jarang' => 'Jarang',
            'cukup' => 'Sedang',
            'sering' => 'Sering',
        ];
        $kategoriDiskon = [
            (int) $pengaturan->diskon_z0 => 'Tidak Layak',
            (int) $pengaturan->diskon_z1 => 'Diskon Reguler',
            (int) $pengaturan->diskon_z2 => 'Diskon Khusus',
            (int) $pengaturan->diskon_z3 => 'Diskon VIP',
        ];

        return view('pengaturan.index', compact(
            'pengaturan',
            'himpunan',
            'aturan',
            'aturanByCombination',
            'kategoriBelanja',
            'kategoriFrekuensi',
            'kategoriDiskon'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $isian = $request->validate([
            'frekuensi_min' => ['required', 'integer', 'min:0', 'max:99999'],
            'frekuensi_mid' => ['required', 'integer', 'gt:frekuensi_min', 'max:99999'],
            'frekuensi_max' => ['required', 'integer', 'gt:frekuensi_mid', 'max:100000'],
            'belanja_min' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'belanja_mid' => ['required', 'numeric', 'gt:belanja_min', 'max:9999999999.99'],
            'belanja_max' => ['required', 'numeric', 'gt:belanja_mid', 'max:9999999999.99'],
            'diskon_z0' => ['required', 'integer', 'in:0'],
            'diskon_z1' => ['required', 'integer', 'min:1', 'max:100'],
            'diskon_z2' => ['required', 'integer', 'gt:diskon_z1', 'max:100'],
            'diskon_z3' => ['required', 'integer', 'gt:diskon_z2', 'max:100'],
        ]);

        DB::transaction(function () use ($isian): void {
            $pengaturan = DB::table('pengaturan_fuzzy')->first();
            if ($pengaturan === null) {
                throw new RuntimeException('Pengaturan fuzzy belum tersedia.');
            }

            DB::table('pengaturan_fuzzy')->where('id', $pengaturan->id)->update([
                'frekuensi_min' => $isian['frekuensi_min'],
                'frekuensi_mid' => $isian['frekuensi_mid'],
                'frekuensi_max' => $isian['frekuensi_max'],
                'belanja_min' => $isian['belanja_min'],
                'belanja_mid' => $isian['belanja_mid'],
                'belanja_max' => $isian['belanja_max'],
                'diskon_z0' => $isian['diskon_z0'],
                'diskon_z1' => $isian['diskon_z1'],
                'diskon_z2' => $isian['diskon_z2'],
                'diskon_z3' => $isian['diskon_z3'],
                'updated_at' => now(),
            ]);

            $aturan = [
                'sedikit' => ['jarang' => $isian['diskon_z0'], 'cukup' => $isian['diskon_z0'], 'sering' => $isian['diskon_z1']],
                'sedang' => ['jarang' => $isian['diskon_z1'], 'cukup' => $isian['diskon_z1'], 'sering' => $isian['diskon_z2']],
                'banyak' => ['jarang' => $isian['diskon_z2'], 'cukup' => $isian['diskon_z2'], 'sering' => $isian['diskon_z3']],
            ];

            foreach ($aturan as $belanja => $frekuensi) {
                foreach ($frekuensi as $kategoriFrekuensi => $diskon) {
                    DB::table('aturan_fuzzy')
                        ->where('kondisi_belanja', $belanja)
                        ->where('kondisi_frekuensi', $kategoriFrekuensi)
                        ->update(['hasil_diskon' => $diskon]);
                }
            }
        });

        return redirect()->route('pengaturan.index')
            ->with('pesan', 'Parameter diperbarui. Keputusan yang sudah tersimpan tetap menjadi snapshot.');
    }
}
