<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recalculate_records_latest_sugeno_decision_without_changing_customer_data(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::create([
            'nama' => 'DASHBOARD-CLIENT',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);
        DB::table('riwayat_keputusan')->insert([
            'id_pelanggan' => $pelanggan->id,
            'periode' => '2026-12-01',
            'total_belanja_bulanan' => 100000,
            'frekuensi_bulanan' => 2,
            'nilai_fuzzy' => 0,
            'status_kelayakan' => 'BELUM LAYAK PROMO',
            'diskon' => 0,
            'tanggal' => '2026-12-01 10:00:00',
        ]);

        $this->actingAs($user)
            ->post(route('dashboard.hitung'))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('pelanggan', [
            'id' => $pelanggan->id,
            'total_belanja' => '100.00',
            'frekuensi' => 2,
        ]);
        $this->assertDatabaseHas('riwayat_keputusan', [
            'id_pelanggan' => $pelanggan->id,
            'periode' => '2026-12-01',
            'nilai_fuzzy' => '0.0000',
            'status_kelayakan' => 'BELUM LAYAK PROMO',
            'diskon' => 0,
        ]);
        $this->assertDatabaseCount('riwayat_keputusan', 2);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('DASHBOARD-CLIENT')
            ->assertSee('Rincian')
            ->assertSee('Rincian aturan Sugeno')
            ->assertSee('promotion-distribution-chart')
            ->assertSee('simulator-frequency-range')
            ->assertSee('simulator-spend-range')
            ->assertSee('Navigasi bawah');
    }

    public function test_dashboard_filters_by_the_latest_eligibility_decision(): void
    {
        $user = User::factory()->create();
        $layak = Pelanggan::create([
            'nama' => 'DASHBOARD-LAYAK',
            'total_belanja' => 400,
            'frekuensi' => 4,
        ]);
        $tidakLayak = Pelanggan::create([
            'nama' => 'DASHBOARD-TIDAK-LAYAK',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);
        DB::table('riwayat_keputusan')->insert([
            [
                'id_pelanggan' => $layak->id,
                'nilai_fuzzy' => 10,
                'status_kelayakan' => 'LAYAK MENDAPATKAN PROMO',
                'diskon' => 10,
                'tanggal' => now()->subDay(),
            ],
            [
                'id_pelanggan' => $tidakLayak->id,
                'nilai_fuzzy' => 0,
                'status_kelayakan' => 'BELUM LAYAK PROMO',
                'diskon' => 0,
                'tanggal' => now(),
            ],
        ]);

        $this->actingAs($user)
            ->get(route('dashboard', ['status' => 'LAYAK MENDAPATKAN PROMO']))
            ->assertOk()
            ->assertSee('DASHBOARD-LAYAK')
            ->assertDontSee('DASHBOARD-TIDAK-LAYAK')
            ->assertDontSee('Data lama');
    }

    public function test_dashboard_search_matches_a_customer_id(): void
    {
        $user = User::factory()->create();
        $matchingCustomer = Pelanggan::create([
            'nama' => 'DASHBOARD-ID-MATCH',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);
        Pelanggan::create([
            'nama' => 'DASHBOARD-ID-OTHER',
            'total_belanja' => 200,
            'frekuensi' => 3,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard', ['cari' => (string) $matchingCustomer->id]))
            ->assertOk()
            ->assertSee('DASHBOARD-ID-MATCH')
            ->assertDontSee('DASHBOARD-ID-OTHER');
    }

    public function test_dashboard_filters_for_customers_without_a_saved_decision(): void
    {
        $user = User::factory()->create();
        $notCalculated = Pelanggan::create([
            'nama' => 'DASHBOARD-PENDING',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);
        $calculated = Pelanggan::create([
            'nama' => 'DASHBOARD-CALCULATED',
            'total_belanja' => 300,
            'frekuensi' => 3,
        ]);
        DB::table('riwayat_keputusan')->insert([
            'id_pelanggan' => $calculated->id,
            'nilai_fuzzy' => 10,
            'status_kelayakan' => 'LAYAK MENDAPATKAN PROMO',
            'diskon' => 10,
            'tanggal' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard', ['status' => 'belum_dihitung']))
            ->assertOk()
            ->assertSee('DASHBOARD-PENDING')
            ->assertDontSee('DASHBOARD-CALCULATED');
    }
}
