<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Services\FuzzyService;
use App\Services\KeputusanService;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class PelangganController extends Controller
{
    public function __construct(
        private FuzzyService $fuzzy,
        private KeputusanService $keputusan
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $filters = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', Rule::in([20, 50, 100])],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $perPage = (int) ($filters['per_page'] ?? 20);
        $cari = $filters['cari'] ?? '';

        $latestDecisionIds = DB::table('riwayat_keputusan')
            ->selectRaw('MAX(id)')
            ->groupBy('id_pelanggan');

        $data = DB::table('pelanggan as p')
            ->join('riwayat_keputusan as r', 'r.id_pelanggan', '=', 'p.id')
            ->whereIn('r.id', $latestDecisionIds)
            ->select(
                'p.id',
                'p.nama',
                'p.no_wa',
                'r.periode',
                'r.total_belanja_bulanan as total_belanja',
                'r.frekuensi_bulanan as frekuensi',
                'r.nilai_fuzzy',
                'r.status_kelayakan',
                'r.diskon'
            )
            ->when($cari !== '', function (Builder $query) use ($cari): void {
                $query->where('p.nama', 'like', '%'.$cari.'%');
            })
            ->orderBy('p.nama')
            ->paginate($perPage)
            ->withQueryString();

        if ($data->currentPage() > $data->lastPage()) {
            return redirect()->route('pelanggan.index', array_filter([
                'cari' => $cari,
                'per_page' => $perPage,
                'page' => $data->lastPage(),
            ], fn (mixed $value): bool => $value !== '' && $value !== null));
        }

        return view('pelanggan.index', compact('data', 'cari'));
    }

    public function create(): View
    {
        return view('pelanggan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $isian = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:pelanggan,nama'],
            'no_wa' => ['nullable', 'string', 'max:24', 'regex:/^\+?[0-9\s().-]+$/'],
            'total_belanja' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'frekuensi' => ['required', 'integer', 'min:0', 'max:100000'],
            'periode' => ['required', 'date_format:Y-m'],
        ]);
        $aturan = DB::table('aturan_fuzzy')->get();

        $pelanggan = DB::transaction(function () use ($isian, $aturan): Pelanggan {
            $pelanggan = Pelanggan::create([
                'nama' => $isian['nama'],
                'no_wa' => $isian['no_wa'] ?? null,
                'total_belanja' => $isian['total_belanja'],
                'frekuensi' => $isian['frekuensi'],
            ]);
            $this->keputusan->hitungDanCatat(
                $pelanggan,
                $aturan,
                (float) $isian['total_belanja'],
                (int) $isian['frekuensi'],
                $isian['periode']
            );

            return $pelanggan;
        });

        return redirect()->route('pelanggan.show', $pelanggan)->with('pesan', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan): View
    {
        $aturan = DB::table('aturan_fuzzy')->get();
        $dataBulanan = $this->dataBulananTerbaru($pelanggan);
        $hasil = $dataBulanan
            ? $this->fuzzy->hitung(
                (float) $dataBulanan->total_belanja_bulanan,
                (float) $dataBulanan->frekuensi_bulanan,
                $aturan
            )
            : null;
        if ($dataBulanan) {
            $pelanggan->setAttribute('total_belanja', $dataBulanan->total_belanja_bulanan);
            $pelanggan->setAttribute('frekuensi', $dataBulanan->frekuensi_bulanan);
        }
        $whatsappUrl = $dataBulanan
            && $dataBulanan->kode_voucher
            && $dataBulanan->status_kelayakan === 'LAYAK MENDAPATKAN PROMO'
            ? Pelanggan::whatsappUrl(
                $pelanggan->no_wa,
                "Halo {$pelanggan->nama}, Anda mendapatkan promo diskon {$dataBulanan->diskon}%. Gunakan kode voucher {$dataBulanan->kode_voucher} untuk berbelanja."
            )
            : null;
        $pengaturan = $this->fuzzy->pengaturan();
        $himpunan = $this->fuzzy->himpunan($pengaturan);
        $grafik = $hasil ? [
            ['Total belanja bulanan (Rp)', $himpunan['belanja'], (float) $dataBulanan->total_belanja_bulanan,
                max((float) $pengaturan->belanja_max * 1.2, (float) $dataBulanan->total_belanja_bulanan * 1.1)],
            ['Frekuensi transaksi bulanan', $himpunan['frekuensi'], (float) $dataBulanan->frekuensi_bulanan,
                max((float) $pengaturan->frekuensi_max + 2, (float) $dataBulanan->frekuensi_bulanan + 1)],
        ] : [];
        $fuzzy = $this->fuzzy;

        return view('pelanggan.show', compact('pelanggan', 'hasil', 'grafik', 'fuzzy', 'dataBulanan', 'whatsappUrl'));
    }

    public function edit(Pelanggan $pelanggan): View
    {
        $dataBulanan = $this->dataBulananTerbaru($pelanggan);
        if ($dataBulanan) {
            $pelanggan->setAttribute('total_belanja', $dataBulanan->total_belanja_bulanan);
            $pelanggan->setAttribute('frekuensi', $dataBulanan->frekuensi_bulanan);
            $pelanggan->setAttribute('periode', Carbon::parse($dataBulanan->periode)->format('Y-m'));
        } else {
            $pelanggan->setAttribute('total_belanja', null);
            $pelanggan->setAttribute('frekuensi', null);
            $pelanggan->setAttribute('periode', now()->format('Y-m'));
        }

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $isian = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pelanggan', 'nama')->ignore($pelanggan->id),
            ],
            'no_wa' => ['nullable', 'string', 'max:24', 'regex:/^\+?[0-9\s().-]+$/'],
            'total_belanja' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'frekuensi' => ['required', 'integer', 'min:0', 'max:100000'],
            'periode' => ['required', 'date_format:Y-m'],
        ]);
        $aturan = DB::table('aturan_fuzzy')->get();

        DB::transaction(function () use ($isian, $pelanggan, $aturan): void {
            $pelanggan->update([
                'nama' => $isian['nama'],
                'no_wa' => $isian['no_wa'] ?? null,
                'total_belanja' => $isian['total_belanja'],
                'frekuensi' => $isian['frekuensi'],
            ]);
            $this->keputusan->hitungDanCatat(
                $pelanggan,
                $aturan,
                (float) $isian['total_belanja'],
                (int) $isian['frekuensi'],
                $isian['periode']
            );
        });

        return redirect()->route('pelanggan.index')->with('pesan', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        DB::transaction(function () use ($pelanggan): void {
            $pelanggan = Pelanggan::query()->lockForUpdate()->findOrFail($pelanggan->id);
            if ($pelanggan->transaksi()->exists()) {
                throw ValidationException::withMessages([
                    'pelanggan' => 'Pelanggan memiliki transaksi tercatat dan tidak dapat dihapus.',
                ]);
            }

            $pelanggan->delete();
        });

        return redirect()->route('pelanggan.index')->with('pesan', 'Pelanggan dan riwayat keputusannya dihapus.');
    }

    public function formImpor(): View
    {
        return view('pelanggan.impor');
    }

    public function impor(Request $request): RedirectResponse
    {
        $request->validate([
            'berkas' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $csv = fopen($request->file('berkas')->getRealPath(), 'r');
        if ($csv === false) {
            throw new RuntimeException('Berkas CSV tidak dapat dibuka.');
        }

        $aturan = DB::table('aturan_fuzzy')->get();
        $masuk = 0;
        $lewat = 0;

        try {
            fgetcsv($csv, escape: '');

            DB::transaction(function () use ($csv, $aturan, &$masuk, &$lewat): void {
                while (($baris = fgetcsv($csv, escape: '')) !== false) {
                    $periode = trim((string) ($baris[1] ?? ''));
                    if (
                        count($baris) < 4
                        || trim((string) $baris[0]) === ''
                        || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)
                        || ! checkdate((int) substr($periode, 5, 2), 1, (int) substr($periode, 0, 4))
                        || ! is_numeric($baris[2])
                        || ! is_numeric($baris[3])
                        || (float) $baris[2] < 0
                        || (float) $baris[2] > 9999999999.99
                        || ! preg_match('/^\d+$/', trim((string) $baris[3]))
                        || (int) $baris[3] > 100000
                    ) {
                        $lewat++;

                        continue;
                    }

                    $pelanggan = Pelanggan::updateOrCreate(
                        ['nama' => trim($baris[0])],
                        [
                            'total_belanja' => $baris[2],
                            'frekuensi' => (int) $baris[3],
                        ]
                    );
                    $this->keputusan->hitungDanCatat(
                        $pelanggan,
                        $aturan,
                        (float) $baris[2],
                        (int) $baris[3],
                        $periode
                    );
                    $masuk++;
                }
            });
        } finally {
            fclose($csv);
        }

        return back()->with('pesan', "$masuk data diproses, $lewat baris dilewati.");
    }

    private function dataBulananTerbaru(Pelanggan $pelanggan): ?object
    {
        return DB::table('riwayat_keputusan')
            ->where('id_pelanggan', $pelanggan->id)
            ->whereNotNull('periode')
            ->orderByDesc('periode')
            ->orderByDesc('id')
            ->first();
    }
}
