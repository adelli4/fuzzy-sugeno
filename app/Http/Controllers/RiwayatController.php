<?php

namespace App\Http\Controllers;

use App\Models\RiwayatKeputusan;
use App\Services\FuzzyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in([
                FuzzyService::STATUS_LAYAK,
                FuzzyService::STATUS_BELUM_LAYAK,
            ])],
        ]);

        $data = RiwayatKeputusan::query()
            ->with('pelanggan:id,nama')
            ->when($filter['cari'] ?? null, function ($query, string $cari): void {
                $query->whereHas('pelanggan', function ($pelanggan) use ($cari): void {
                    $pelanggan->where('nama', 'like', '%'.$cari.'%');
                });
            })
            ->when($filter['status'] ?? null, function ($query, string $status): void {
                $query->where('status_kelayakan', $status);
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('riwayat.index', [
            'data' => $data,
            'ringkasan' => [
                'total' => RiwayatKeputusan::query()->count(),
                'layak' => RiwayatKeputusan::query()
                    ->where('status_kelayakan', FuzzyService::STATUS_LAYAK)
                    ->count(),
                'rata_diskon' => (float) (RiwayatKeputusan::query()->avg('diskon') ?? 0),
            ],
            'filter' => [
                'cari' => $filter['cari'] ?? '',
                'status' => $filter['status'] ?? '',
            ],
        ]);
    }

    public function destroy(RiwayatKeputusan $riwayat): RedirectResponse
    {
        $riwayat->delete();

        return redirect()->route('riwayat.index')->with('pesan', 'Satu riwayat perhitungan dihapus.');
    }
}
