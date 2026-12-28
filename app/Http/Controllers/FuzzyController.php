<?php

namespace App\Http\Controllers;

use App\Services\FuzzyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FuzzyController extends Controller
{
    public function __construct(private FuzzyService $fuzzy) {}

    public function create(): View
    {
        return view('fuzzy.index');
    }

    public function store(Request $request): View
    {
        $isian = $request->validate([
            'total_belanja' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'frekuensi' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        $hasil = $this->fuzzy->hitung(
            (float) $isian['total_belanja'],
            (float) $isian['frekuensi'],
            DB::table('aturan_fuzzy')->get()
        );
        $pengaturan = $this->fuzzy->pengaturan();
        $himpunan = $this->fuzzy->himpunan($pengaturan);
        $grafik = [
            ['Total belanja (Rp)', $himpunan['belanja'], (float) $isian['total_belanja'],
                max((float) $pengaturan->belanja_max * 1.2, (float) $isian['total_belanja'] * 1.1)],
            ['Frekuensi transaksi', $himpunan['frekuensi'], (float) $isian['frekuensi'],
                max((float) $pengaturan->frekuensi_max + 2, (float) $isian['frekuensi'] + 1)],
        ];
        $fuzzy = $this->fuzzy;

        return view('fuzzy.index', compact('isian', 'hasil', 'grafik', 'fuzzy'));
    }

    public function preview(Request $request): JsonResponse
    {
        $isian = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'total_belanja' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'frekuensi' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        $hasil = $this->fuzzy->hitung(
            (float) $isian['total_belanja'],
            (float) $isian['frekuensi'],
            DB::table('aturan_fuzzy')->get()
        );

        return response()->json([
            'nama' => $isian['nama'],
            'skor' => $hasil['skor'],
            'status' => $hasil['status'],
            'diskon' => $hasil['diskon'],
            'kategori_promo' => $hasil['kategoriPromo'],
            'mu' => $hasil['mu'],
            'inferensi' => $hasil['inferensi'],
            'pembilang' => $hasil['pembilang'],
            'penyebut' => $hasil['penyebut'],
        ]);
    }
}
