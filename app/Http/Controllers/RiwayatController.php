<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in([
                'BELUM LAYAK PROMO',
                'LAYAK MENDAPATKAN PROMO',
            ])],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $data = DB::table('riwayat_keputusan as r')
            ->join('pelanggan as p', 'p.id', '=', 'r.id_pelanggan')
            ->when($validated['cari'] ?? null, function (Builder $query, string $cari): void {
                $query->where('p.nama', 'like', "%$cari%");
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('r.status_kelayakan', $status);
            })
            ->when($validated['dari'] ?? null, function (Builder $query, string $tanggal): void {
                $query->whereDate('r.tanggal', '>=', $tanggal);
            })
            ->when($validated['sampai'] ?? null, function (Builder $query, string $tanggal): void {
                $query->whereDate('r.tanggal', '<=', $tanggal);
            })
            ->select(
                'r.id',
                'r.id_pelanggan',
                'p.nama',
                'r.periode',
                'r.total_belanja_bulanan as total_belanja',
                'r.frekuensi_bulanan as frekuensi',
                'r.nilai_fuzzy',
                'r.status_kelayakan',
                'r.diskon',
                'r.tanggal'
            )
            ->orderByDesc('r.tanggal')
            ->orderByDesc('r.id')
            ->paginate(25)
            ->withQueryString();

        return view('riwayat.index', compact('data'));
    }
}
