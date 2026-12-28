<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Services\KeputusanService;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function __construct(private KeputusanService $keputusan) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $data = Transaksi::query()
            ->with(['pelanggan:id,nama', 'user:id,name'])
            ->when($validated['cari'] ?? null, function ($query, string $cari): void {
                $query->whereHas('pelanggan', fn (EloquentBuilder $pelanggan) => $pelanggan->where('nama', 'like', "%$cari%"));
            })
            ->when($validated['dari'] ?? null, fn ($query, string $tanggal) => $query->whereDate('tanggal', '>=', $tanggal))
            ->when($validated['sampai'] ?? null, fn ($query, string $tanggal) => $query->whereDate('tanggal', '<=', $tanggal))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $pelanggan = Pelanggan::query()->orderBy('nama')->get(['id', 'nama']);

        return view('transaksi.index', compact('data', 'pelanggan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $isian = $request->validate([
            'pelanggan_id' => ['required', 'integer', 'exists:pelanggan,id'],
            'jumlah' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);
        $aturan = DB::table('aturan_fuzzy')->get();

        DB::transaction(function () use ($isian, $aturan): void {
            $pelanggan = Pelanggan::query()->lockForUpdate()->findOrFail($isian['pelanggan_id']);
            $periode = Carbon::parse($isian['tanggal'])->startOfMonth()->toDateString();

            Transaksi::create([
                'pelanggan_id' => $pelanggan->id,
                'user_id' => Auth::id(),
                'jumlah' => $isian['jumlah'],
                'tanggal' => $isian['tanggal'],
                'catatan' => $isian['catatan'] ?? null,
            ]);

            $dataBulananSebelumnya = DB::table('riwayat_keputusan')
                ->where('id_pelanggan', $pelanggan->id)
                ->whereDate('periode', $periode)
                ->whereNotNull('total_belanja_bulanan')
                ->orderByDesc('id')
                ->first();
            $totalBulanan = round(
                (float) ($dataBulananSebelumnya->total_belanja_bulanan ?? 0) + (float) $isian['jumlah'],
                2
            );
            $frekuensiBulanan = (int) ($dataBulananSebelumnya->frekuensi_bulanan ?? 0) + 1;

            if ($totalBulanan > 9999999999.99 || $frekuensiBulanan > 100000) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Transaksi ini akan melewati batas penyimpanan data bulanan.',
                ]);
            }

            $pelanggan->update([
                'total_belanja' => $totalBulanan,
                'frekuensi' => $frekuensiBulanan,
            ]);

            $this->keputusan->hitungDanCatat(
                $pelanggan,
                $aturan,
                $totalBulanan,
                $frekuensiBulanan,
                $periode
            );
        });

        return redirect()->route('transaksi.index')->with('pesan', 'Transaksi dicatat dan kelayakan pelanggan diperbarui.');
    }
}
