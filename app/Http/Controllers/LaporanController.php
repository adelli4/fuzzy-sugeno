<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $query = $this->queryFor($filters);
        $rekap = (clone $query)
            ->selectRaw('r.status_kelayakan as status, COUNT(*) as jumlah')
            ->groupBy('r.status_kelayakan')
            ->pluck('jumlah', 'status');
        $data = $query
            ->select('p.id', 'p.nama', 'r.periode', 'r.total_belanja_bulanan as total_belanja', 'r.frekuensi_bulanan as frekuensi', 'r.nilai_fuzzy', 'r.status_kelayakan', 'r.diskon', 'r.tanggal')
            ->orderByDesc('r.nilai_fuzzy')
            ->orderBy('p.nama')
            ->paginate(25)
            ->withQueryString();

        return view('laporan.index', compact('data', 'filters', 'rekap'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $query = $this->queryFor($filters)
            ->select('p.nama', 'r.periode', 'r.total_belanja_bulanan as total_belanja', 'r.frekuensi_bulanan as frekuensi', 'r.nilai_fuzzy', 'r.status_kelayakan', 'r.diskon', 'r.tanggal')
            ->orderByDesc('r.nilai_fuzzy')
            ->orderBy('p.nama');

        return response()->streamDownload(function () use ($query): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Kode pelanggan', 'Periode', 'Total belanja bulanan (IDR)', 'Frekuensi bulanan', 'Hasil Sugeno persen', 'Status', 'Diskon persen', 'Tanggal keputusan'], escape: '');

            $query->chunk(500, function ($rows) use ($stream): void {
                foreach ($rows as $row) {
                    fputcsv($stream, [
                        $this->safeCsvValue($row->nama),
                        $row->periode,
                        $row->total_belanja,
                        $row->frekuensi,
                        $row->nilai_fuzzy,
                        $row->status_kelayakan,
                        $row->diskon,
                        $row->tanggal,
                    ], escape: '');
                }
            });
        }, 'laporan-kelayakan-diskon.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @param  array<string, string|null>  $filters
     */
    private function queryFor(array $filters): Builder
    {
        $latestDecisionIds = DB::table('riwayat_keputusan')
            ->selectRaw('MAX(id) as id')
            ->groupBy('id_pelanggan');

        return DB::table('riwayat_keputusan as r')
            ->joinSub($latestDecisionIds, 'latest', 'latest.id', '=', 'r.id')
            ->join('pelanggan as p', 'p.id', '=', 'r.id_pelanggan')
            ->when($filters['status'], fn (Builder $query, string $status) => $query->where('r.status_kelayakan', $status))
            ->when($filters['dari'], fn (Builder $query, string $tanggal) => $query->whereDate('r.tanggal', '>=', $tanggal))
            ->when($filters['sampai'], fn (Builder $query, string $tanggal) => $query->whereDate('r.tanggal', '<=', $tanggal))
            ->when($filters['cari'], fn (Builder $query, string $cari) => $query->where('p.nama', 'like', "%$cari%"));
    }

    /**
     * @return array<string, string|null>
     */
    private function validatedFilters(Request $request): array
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

        return [
            'cari' => $validated['cari'] ?? null,
            'status' => $validated['status'] ?? null,
            'dari' => $validated['dari'] ?? null,
            'sampai' => $validated['sampai'] ?? null,
        ];
    }

    private function safeCsvValue(string $value): string
    {
        return preg_match('/^[\t\r\n ]*[=+\-@]/', $value) === 1 ? "\t".$value : $value;
    }
}
