<?php

namespace App\Http\Controllers;

use App\Services\Fuzzy\KurvaFuzzy;
use App\Services\FuzzyService;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AturanController extends Controller
{
    public function index(FuzzyService $fuzzy): View
    {
        $pengaturan = $fuzzy->pengaturan();
        $kurva = new KurvaFuzzy($pengaturan);
        $aturan = DB::table('aturan_fuzzy')->orderBy('id')->get()->values();

        return view('aturan.index', [
            'pengaturan' => $pengaturan,
            'himpunan' => [
                'belanja' => $kurva->belanja(),
                'frekuensi' => $kurva->frekuensi(),
            ],
            'aturan' => $aturan,
            'matriks' => $this->matriksAturan($aturan),
        ]);
    }

    /**
     * @return array<string, array<string, float>>
     */
    private function matriksAturan(iterable $aturan): array
    {
        $matriks = [];

        foreach ($aturan as $rule) {
            $matriks[$rule->kondisi_belanja][$rule->kondisi_frekuensi] = (float) $rule->hasil_diskon;
        }

        return $matriks;
    }
}
