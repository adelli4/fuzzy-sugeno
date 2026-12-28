<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RiwayatControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_history_page_renders_saved_decision(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::create([
            'nama' => 'HISTORY-CLIENT',
            'total_belanja' => 300,
            'frekuensi' => 4,
        ]);
        DB::table('riwayat_keputusan')->insert([
            'id_pelanggan' => $pelanggan->id,
            'nilai_fuzzy' => 10,
            'status_kelayakan' => 'LAYAK MENDAPATKAN PROMO',
            'diskon' => 10,
            'tanggal' => '2026-01-01 10:00:00',
        ]);

        $this->actingAs($user)
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('HISTORY-CLIENT')
            ->assertSee('LAYAK MENDAPATKAN PROMO');
    }
}
