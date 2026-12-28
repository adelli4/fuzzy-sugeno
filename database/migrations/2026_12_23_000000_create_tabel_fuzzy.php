<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->decimal('total_belanja', 12, 2);
            $t->unsignedInteger('frekuensi');
        });

        Schema::create('aturan_fuzzy', function (Blueprint $t) {
            $t->id();
            $t->string('kondisi_belanja');
            $t->string('kondisi_frekuensi');
            $t->unsignedTinyInteger('hasil_diskon');
        });

        Schema::create('riwayat_keputusan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pelanggan')->constrained('pelanggan')->cascadeOnDelete();
            $t->decimal('nilai_fuzzy', 8, 4);
            $t->string('status_kelayakan');
            $t->unsignedTinyInteger('diskon');
            $t->dateTime('tanggal');
        });

        // 9 aturan: baris = belanja, kolom = frekuensi (jarang, cukup, sering)
        $tabel = ['sedikit' => [0, 0, 10], 'sedang' => [0, 10, 25], 'banyak' => [10, 25, 25]];
        foreach ($tabel as $belanja => $diskon) {
            foreach (['jarang', 'cukup', 'sering'] as $i => $frek) {
                DB::table('aturan_fuzzy')->insert([
                    'kondisi_belanja' => $belanja,
                    'kondisi_frekuensi' => $frek,
                    'hasil_diskon' => $diskon[$i],
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_keputusan');
        Schema::dropIfExists('aturan_fuzzy');
        Schema::dropIfExists('pelanggan');
    }
};
