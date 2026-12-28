<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('riwayat_keputusan', function (Blueprint $table): void {
            $table->date('periode')->nullable();
            $table->decimal('total_belanja_bulanan', 12, 2)->nullable();
            $table->unsignedInteger('frekuensi_bulanan')->nullable();
            $table->decimal('diskon', 5, 2)->change();
        });

        $aturan = [
            'sedikit' => ['jarang' => 0, 'cukup' => 0, 'sering' => 10],
            'sedang' => ['jarang' => 10, 'cukup' => 10, 'sering' => 20],
            'banyak' => ['jarang' => 20, 'cukup' => 20, 'sering' => 30],
        ];

        foreach ($aturan as $belanja => $frekuensi) {
            foreach ($frekuensi as $kategoriFrekuensi => $diskon) {
                DB::table('aturan_fuzzy')
                    ->where('kondisi_belanja', $belanja)
                    ->where('kondisi_frekuensi', $kategoriFrekuensi)
                    ->update(['hasil_diskon' => $diskon]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $aturan = [
            'sedikit' => ['jarang' => 0, 'cukup' => 0, 'sering' => 10],
            'sedang' => ['jarang' => 0, 'cukup' => 10, 'sering' => 25],
            'banyak' => ['jarang' => 10, 'cukup' => 25, 'sering' => 25],
        ];

        foreach ($aturan as $belanja => $frekuensi) {
            foreach ($frekuensi as $kategoriFrekuensi => $diskon) {
                DB::table('aturan_fuzzy')
                    ->where('kondisi_belanja', $belanja)
                    ->where('kondisi_frekuensi', $kategoriFrekuensi)
                    ->update(['hasil_diskon' => $diskon]);
            }
        }

        Schema::table('riwayat_keputusan', function (Blueprint $table): void {
            $table->dropColumn(['periode', 'total_belanja_bulanan', 'frekuensi_bulanan']);
            $table->unsignedTinyInteger('diskon')->change();
        });
    }
};
