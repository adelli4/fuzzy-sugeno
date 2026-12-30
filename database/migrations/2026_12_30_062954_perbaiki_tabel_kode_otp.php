<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('kode_otp');

        Schema::create('kode_otp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_hash');
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->timestamp('dipakai_pada')->nullable();
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->timestamp('dibuat_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_otp');
    }
};
