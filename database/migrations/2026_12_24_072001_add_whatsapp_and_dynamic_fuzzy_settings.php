<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pelanggan', function (Blueprint $table): void {
            $table->string('no_wa', 24)->nullable()->after('nama');
        });

        Schema::table('riwayat_keputusan', function (Blueprint $table): void {
            $table->string('kategori_promo', 40)->nullable()->after('diskon');
            $table->string('kode_voucher', 24)->nullable()->unique()->after('kategori_promo');
        });

        Schema::create('pengaturan_fuzzy', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('frekuensi_min');
            $table->unsignedInteger('frekuensi_mid');
            $table->unsignedInteger('frekuensi_max');
            $table->decimal('belanja_min', 12, 2);
            $table->decimal('belanja_mid', 12, 2);
            $table->decimal('belanja_max', 12, 2);
            $table->unsignedTinyInteger('diskon_z0')->default(0);
            $table->unsignedTinyInteger('diskon_z1');
            $table->unsignedTinyInteger('diskon_z2');
            $table->unsignedTinyInteger('diskon_z3');
            $table->timestamps();
        });

        DB::table('pengaturan_fuzzy')->insert([
            'id' => 1,
            'frekuensi_min' => 2,
            'frekuensi_mid' => 4,
            'frekuensi_max' => 6,
            'belanja_min' => 200000,
            'belanja_mid' => 600000,
            'belanja_max' => 1000000,
            'diskon_z0' => 0,
            'diskon_z1' => 10,
            'diskon_z2' => 20,
            'diskon_z3' => 30,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_fuzzy');

        Schema::table('riwayat_keputusan', function (Blueprint $table): void {
            $table->dropUnique(['kode_voucher']);
            $table->dropColumn(['kategori_promo', 'kode_voucher']);
        });

        Schema::table('pelanggan', function (Blueprint $table): void {
            $table->dropColumn('no_wa');
        });
    }
};
