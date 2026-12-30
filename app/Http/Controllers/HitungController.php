<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\RiwayatKeputusan;
use App\Services\FuzzyService;
use App\Services\KeputusanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HitungController extends Controller
{
    public function __construct(
        private readonly FuzzyService $fuzzy,
        private readonly KeputusanService $keputusan
    ) {}

    public function index(): View
    {
        $pengaturan = $this->fuzzy->pengaturan();

        return view('hitung.index', [
            'pengaturan' => $pengaturan,
            'contoh' => $this->contohInput($pengaturan),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $isian = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'total_belanja' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'frekuensi' => ['required', 'integer', 'min:0', 'max:100000'],
        ], [
            'nama.required' => 'Isi nama pelanggan dulu.',
            'total_belanja.numeric' => 'Total belanja harus berupa angka.',
            'frekuensi.integer' => 'Frekuensi harus bilangan bulat.',
        ]);

        $aturan = DB::table('aturan_fuzzy')->orderBy('id')->get();

        $baris = DB::transaction(function () use ($isian, $aturan): array {
            $pelanggan = Pelanggan::query()->firstOrNew(['nama' => $isian['nama']]);
            $pelanggan->total_belanja = $isian['total_belanja'];
            $pelanggan->frekuensi = $isian['frekuensi'];
            $pelanggan->save();

            return $this->keputusan->hitungDanCatat(
                $pelanggan,
                $aturan,
                (float) $isian['total_belanja'],
                (int) $isian['frekuensi']
            );
        });

        return redirect()->route('hitung.hasil', $baris['id']);
    }

    public function hasil(RiwayatKeputusan $riwayat): View
    {
        $aturan = DB::table('aturan_fuzzy')->orderBy('id')->get();
        $hasil = $this->fuzzy->hitung(
            (float) $riwayat->total_belanja_bulanan,
            (float) $riwayat->frekuensi_bulanan,
            $aturan
        );

        return view('hitung.hasil', [
            'riwayat' => $riwayat,
            'pelanggan' => $riwayat->pelanggan,
            'hasil' => $hasil,
        ]);
    }

    /**
     * Tiga contoh cepat untuk mengisi formulir.
     *
     * @return list<array{label: string, total_belanja: float, frekuensi: int}>
     */
    private function contohInput(object $pengaturan): array
    {
        return [
            [
                'label' => 'Data uji A',
                'total_belanja' => (float) $pengaturan->belanja_min * 0.75,
                'frekuensi' => max(1, (int) $pengaturan->frekuensi_min - 1),
            ],
            [
                'label' => 'Data uji E',
                'total_belanja' => (float) $pengaturan->belanja_mid,
                'frekuensi' => (int) $pengaturan->frekuensi_mid,
            ],
            [
                'label' => 'Data uji H',
                'total_belanja' => (float) $pengaturan->belanja_max,
                'frekuensi' => (int) $pengaturan->frekuensi_max,
            ],
        ];
    }
}
