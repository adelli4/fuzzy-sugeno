<?php

namespace App\Console\Commands;

use App\Services\FuzzyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class UjiFuzzy extends Command
{
    protected $signature = 'fuzzy:uji';

    protected $description = 'Impor data pelanggan, hitung fuzzy, dan tampilkan rekap';

    public function handle(FuzzyService $fuzzy): int
    {
        $berkas = fopen(storage_path('app/data_pelanggan_nov2011.csv'), 'r');
        if ($berkas === false) {
            throw new RuntimeException('Berkas CSV pengujian tidak dapat dibuka.');
        }

        $header = fgetcsv($berkas, escape: '');
        if ($header === false || count($header) < 4) {
            fclose($berkas);
            $this->error('Dataset lama tidak memiliki kolom periode bulanan dan tidak dapat dipakai untuk model Rupiah.');

            return self::FAILURE;
        }

        $aturan = DB::table('aturan_fuzzy')->get();
        $rekap = [];

        DB::transaction(function () use ($berkas, $aturan, $fuzzy, &$rekap): void {
            while ($baris = fgetcsv($berkas, escape: '')) {
                [$nama, $periode, $belanja, $frek] = $baris;
                $pelanggan = DB::table('pelanggan')->where('nama', $nama)->first();
                $id = $pelanggan
                    ? $pelanggan->id
                    : DB::table('pelanggan')->insertGetId([
                        'nama' => $nama,
                        'total_belanja' => $belanja,
                        'frekuensi' => $frek,
                    ]);
                $h = $fuzzy->hitung((float) $belanja, (float) $frek, $aturan);
                DB::table('riwayat_keputusan')->insert([
                    'id_pelanggan' => $id,
                    'periode' => $periode.'-01',
                    'total_belanja_bulanan' => $belanja,
                    'frekuensi_bulanan' => $frek,
                    'nilai_fuzzy' => $h['skor'],
                    'status_kelayakan' => $h['status'],
                    'diskon' => $h['diskon'],
                    'tanggal' => now(),
                ]);
                $rekap[$h['status']] = ($rekap[$h['status']] ?? 0) + 1;
            }
        });
        fclose($berkas);

        foreach ($rekap as $status => $jumlah) {
            $this->line("$status: $jumlah");
        }
        $contoh = $fuzzy->hitung(850000, 5, $aturan);
        $this->info("Pelanggan 13021: skor {$contoh['skor']}, {$contoh['status']}");

        return self::SUCCESS;
    }
}
