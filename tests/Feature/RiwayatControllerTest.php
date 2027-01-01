<?php

namespace Tests\Feature;

use App\Models\RiwayatKeputusan;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RiwayatControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authenticated_users_can_read_shared_history(): void
    {
        $creator = User::factory()->create();
        $reader = User::factory()->create();

        $this->actingAs($creator)
            ->post(route('hitung.proses'), [
                'nama' => 'Pelanggan Bersama',
                'total_belanja' => 100000,
                'frekuensi' => 5,
            ])
            ->assertRedirect();

        $response = $this->actingAs($reader)->get(route('riwayat.index'));

        $response->assertOk()
            ->assertSee('Pelanggan Bersama')
            ->assertSee('data-scroll-reveal', false)
            ->assertSee('data-scroll-top', false)
            ->assertSee('aria-label="Navigasi bawah"', false)
            ->assertSee('id="mobile-menu-toggle"', false)
            ->assertSee('aria-haspopup="dialog"', false)
            ->assertSee('id="mobile-menu-sheet"', false)
            ->assertSee('data-sheet-handle', false)
            ->assertSee('Keluar dari akun')
            ->assertSee('Kembali ke atas')
            ->assertDontSee('Hapus');
    }

    public function test_history_summary_uses_one_aggregate_query_and_returns_the_same_totals(): void
    {
        $user = User::factory()->create();
        $customerId = DB::table('pelanggan')->insertGetId([
            'nama' => 'Pelanggan Ringkasan',
            'total_belanja' => 100000,
            'frekuensi' => 2,
        ]);

        DB::table('riwayat_keputusan')->insert([
            [
                'id_pelanggan' => $customerId,
                'nilai_fuzzy' => 0.5,
                'status_kelayakan' => 'LAYAK MENDAPATKAN PROMO',
                'diskon' => 10,
                'tanggal' => '2026-12-30 12:00:00',
            ],
            [
                'id_pelanggan' => $customerId,
                'nilai_fuzzy' => 0.25,
                'status_kelayakan' => 'BELUM LAYAK PROMO',
                'diskon' => 20,
                'tanggal' => '2026-12-31 12:00:00',
            ],
        ]);

        $aggregateQueries = [];
        DB::listen(function (QueryExecuted $query) use (&$aggregateQueries): void {
            if (str_contains(strtolower($query->sql), 'avg(')) {
                $aggregateQueries[] = $query->sql;
            }
        });

        $response = $this->actingAs($user)->get(route('riwayat.index'));

        $response->assertOk()
            ->assertViewHas('ringkasan', [
                'total' => 2,
                'layak' => 1,
                'rata_diskon' => 15.0,
            ]);
        $this->assertCount(1, $aggregateQueries);
        $this->assertStringContainsString('count(case when', strtolower($aggregateQueries[0]));
    }

    public function test_empty_history_summary_returns_zero_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertViewHas('ringkasan', [
                'total' => 0,
                'layak' => 0,
                'rata_diskon' => 0.0,
            ]);
    }

    public function test_history_dates_are_displayed_in_indonesian_western_indonesia_time(): void
    {
        $user = User::factory()->create();

        $this->travelTo('2026-12-30 13:31:00 UTC');

        try {
            $this->actingAs($user)
                ->post(route('hitung.proses'), [
                    'nama' => 'Pelanggan Bertanggal',
                    'total_belanja' => 100000,
                    'frekuensi' => 5,
                ])
                ->assertRedirect();

            $response = $this->actingAs($user)->get(route('riwayat.index'));
        } finally {
            $this->travelBack();
        }

        $response->assertOk()
            ->assertSee('30 Desember 2026, 20.31 WIB');
    }

    public function test_regular_user_cannot_delete_shared_history(): void
    {
        $reader = User::factory()->create();

        $this->actingAs($reader)
            ->post(route('hitung.proses'), [
                'nama' => 'Pelanggan Tidak Dapat Dihapus',
                'total_belanja' => 100000,
                'frekuensi' => 5,
            ])
            ->assertRedirect();

        $history = RiwayatKeputusan::query()->sole();

        $this->delete(route('riwayat.destroy', $history))
            ->assertForbidden();

        $this->assertModelExists($history);
    }

    public function test_administrator_can_delete_shared_history(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('hitung.proses'), [
                'nama' => 'Pelanggan Dihapus Admin',
                'total_belanja' => 100000,
                'frekuensi' => 5,
            ])
            ->assertRedirect();

        $history = RiwayatKeputusan::query()->sole();

        $this->delete(route('riwayat.destroy', $history))
            ->assertRedirect(route('riwayat.index'));

        $this->assertDatabaseMissing('riwayat_keputusan', ['id' => $history->id]);
    }
}
