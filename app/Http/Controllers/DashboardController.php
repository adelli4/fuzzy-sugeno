<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Services\FuzzyService;
use App\Services\KeputusanService;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, FuzzyService $fuzzy): View
    {
        $filters = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', Rule::in([
                'BELUM LAYAK PROMO',
                'LAYAK MENDAPATKAN PROMO',
                'belum_dihitung',
            ])],
        ]);

        $latestDecisionIds = DB::table('riwayat_keputusan')
            ->selectRaw('MAX(id)')
            ->groupBy('id_pelanggan');
        $latestDecisions = DB::table('riwayat_keputusan')->whereIn('id', $latestDecisionIds);

        $jumlahTerhitung = (clone $latestDecisions)->count();
        $jumlahLayak = (clone $latestDecisions)
            ->where('status_kelayakan', 'LAYAK MENDAPATKAN PROMO')
            ->count();
        $jumlahPelanggan = Pelanggan::query()->count();
        $jumlahTransaksi = Transaksi::query()->count();
        $persentaseLayak = $jumlahTerhitung > 0
            ? round($jumlahLayak / $jumlahTerhitung * 100, 1)
            : 0;
        $pengaturan = $fuzzy->pengaturan();
        $kategoriPromo = [
            'Tidak Layak' => 0,
            'Diskon Reguler' => 0,
            'Diskon Khusus' => 0,
            'Diskon VIP' => 0,
        ];
        $latestDecisionRows = (clone $latestDecisions)->get(['diskon']);
        foreach ($latestDecisionRows as $decision) {
            $kategori = $fuzzy->kategoriPromo((float) $decision->diskon, $pengaturan);
            $kategoriPromo[$kategori]++;
        }
        $rataRataDiskon = $latestDecisionRows->isNotEmpty()
            ? round((float) $latestDecisionRows->avg('diskon'), 2)
            : 0;

        $evaluasi = DB::table('pelanggan as p')
            ->leftJoinSub($latestDecisions, 'r', function (JoinClause $join): void {
                $join->on('r.id_pelanggan', '=', 'p.id');
            })
            ->select(
                'p.id',
                'p.nama',
                'p.no_wa',
                'r.periode',
                'r.total_belanja_bulanan as total_belanja',
                'r.frekuensi_bulanan as frekuensi',
                'r.id as keputusan_id',
                'r.nilai_fuzzy',
                'r.status_kelayakan',
                'r.diskon',
                'r.kategori_promo',
                'r.kode_voucher'
            )
            ->when($filters['cari'] ?? null, function ($query, string $cari): void {
                $query->where(function ($query) use ($cari): void {
                    $query->where('p.nama', 'like', "%$cari%");

                    if (ctype_digit($cari)) {
                        $query->orWhere('p.id', (int) $cari);
                    }
                });
            })
            ->when($filters['status'] ?? null, function ($query, string $status): void {
                if ($status === 'belum_dihitung') {
                    $query->whereNull('r.id');

                    return;
                }

                $query->where('r.status_kelayakan', $status);
            })
            ->orderByDesc('r.nilai_fuzzy')
            ->orderBy('p.nama')
            ->paginate(10)
            ->withQueryString();
        $aturan = DB::table('aturan_fuzzy')->get();
        $evaluasi->getCollection()->transform(function (object $item) use ($aturan, $fuzzy, $pengaturan): object {
            if ($item->keputusan_id !== null && $item->total_belanja !== null && $item->frekuensi !== null) {
                $item->perhitungan = $fuzzy->hitung(
                    (float) $item->total_belanja,
                    (float) $item->frekuensi,
                    $aturan
                );
            }
            if ($item->diskon !== null && $item->kategori_promo === null) {
                $item->kategori_promo = $fuzzy->kategoriPromo((float) $item->diskon, $pengaturan);
            }
            if (
                $item->no_wa
                && $item->kode_voucher
                && $item->status_kelayakan === 'LAYAK MENDAPATKAN PROMO'
            ) {
                $item->whatsapp_url = Pelanggan::whatsappUrl(
                    $item->no_wa,
                    "Halo {$item->nama}, Anda mendapatkan promo diskon {$item->diskon}%. Gunakan kode voucher {$item->kode_voucher} untuk berbelanja."
                );
            }

            return $item;
        });
        $frekuensiTertinggi = max((int) (DB::table('riwayat_keputusan')->max('frekuensi_bulanan') ?? 0), 1);

        return view('dashboard.index', [
            'jumlahPelanggan' => $jumlahPelanggan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'jumlahTerhitung' => $jumlahTerhitung,
            'jumlahLayak' => $jumlahLayak,
            'persentaseLayak' => $persentaseLayak,
            'rataRataDiskon' => $rataRataDiskon,
            'kategoriPromo' => $kategoriPromo,
            'pengaturanFuzzy' => $pengaturan,
            'evaluasi' => $evaluasi,
            'frekuensiTertinggi' => $frekuensiTertinggi,
            'filters' => [
                'cari' => $filters['cari'] ?? '',
                'status' => $filters['status'] ?? '',
            ],
        ]);
    }

    public function hitungSemua(KeputusanService $keputusan): RedirectResponse
    {
        $aturan = DB::table('aturan_fuzzy')->get();
        $periodeIni = Carbon::now()->startOfMonth()->toDateString();
        $latestDecisionIds = DB::table('riwayat_keputusan')
            ->where('periode', $periodeIni)
            ->selectRaw('MAX(id)')
            ->groupBy('id_pelanggan');
        $decisions = DB::table('riwayat_keputusan')
            ->whereIn('id', $latestDecisionIds)
            ->orderBy('id')
            ->get();
        $jumlah = 0;

        DB::transaction(function () use ($decisions, $aturan, $keputusan, &$jumlah): void {
            foreach ($decisions->chunk(200) as $batch) {
                $pelangganIds = $batch->pluck('id_pelanggan')->unique();
                $pelangganById = Pelanggan::query()->whereIn('id', $pelangganIds)->get()->keyBy('id');
                $baris = $batch->map(function (object $decision) use ($pelangganById, $aturan, $keputusan): array {
                    return $keputusan->buatBaris(
                        $pelangganById[$decision->id_pelanggan],
                        $aturan,
                        (float) $decision->total_belanja_bulanan,
                        (int) $decision->frekuensi_bulanan,
                        $decision->periode
                    );
                })->all();

                if ($baris !== []) {
                    DB::table('riwayat_keputusan')->insert($baris);
                    $jumlah += count($baris);
                }
            }
        });

        return redirect()->route('dashboard')->with('pesan', "$jumlah pelanggan berhasil dihitung ulang.");
    }
}
