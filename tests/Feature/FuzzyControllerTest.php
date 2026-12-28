<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FuzzyControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_preview_returns_sugeno_result_without_saving_a_decision(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('fuzzy.preview'), [
            'nama' => 'Nadia Putri',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);

        $response->assertOk()
            ->assertJsonStructure(['nama', 'skor', 'status', 'diskon', 'inferensi'])
            ->assertJsonPath('nama', 'Nadia Putri')
            ->assertJsonPath('skor', 0)
            ->assertJsonPath('status', 'BELUM LAYAK PROMO')
            ->assertJsonPath('diskon', 0);
        $this->assertDatabaseCount('riwayat_keputusan', 0);
    }

    public function test_preview_rejects_invalid_frequency_without_saving_a_decision(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('fuzzy.preview'), [
                'nama' => 'Nadia Putri',
                'total_belanja' => 100,
                'frekuensi' => -1,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['frekuensi']);

        $this->assertDatabaseCount('riwayat_keputusan', 0);
    }

    public function test_preview_requires_authentication(): void
    {
        $this->postJson(route('fuzzy.preview'), [
            'nama' => 'Nadia Putri',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ])->assertUnauthorized();
    }

    public function test_manual_calculation_displays_result_without_saving_a_decision(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('fuzzy.calculate'), [
                'total_belanja' => 100,
                'frekuensi' => 2,
            ])
            ->assertOk()
            ->assertSee('BELUM LAYAK PROMO')
            ->assertSee('0,0000')
            ->assertSee('Fuzzifikasi')
            ->assertSee('dirata-ratakan dengan bobot')
            ->assertSee('rekomendasi persentase diskon');

        $this->assertDatabaseCount('riwayat_keputusan', 0);
    }

    public function test_preview_returns_weighted_discount_as_the_final_discount(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('fuzzy.preview'), [
            'nama' => 'Nadia Putri',
            'total_belanja' => 850000,
            'frekuensi' => 5,
        ]);

        $response->assertOk()
            ->assertJsonPath('skor', 20.7143)
            ->assertJsonPath('status', 'LAYAK MENDAPATKAN PROMO')
            ->assertJsonPath('diskon', 20.71)
            ->assertJsonPath('kategori_promo', 'Diskon Khusus');
    }

    public function test_preview_marks_exactly_five_percent_as_eligible(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('fuzzy.preview'), [
            'nama' => 'Nadia Putri',
            'total_belanja' => 100000,
            'frekuensi' => 5,
        ])->assertOk()
            ->assertJsonPath('skor', 5)
            ->assertJsonPath('status', 'LAYAK MENDAPATKAN PROMO')
            ->assertJsonPath('diskon', 5);
    }

    public function test_preview_keeps_weighted_discount_when_below_eligibility_threshold(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('fuzzy.preview'), [
            'nama' => 'Nadia Putri',
            'total_belanja' => 250000,
            'frekuensi' => 4,
        ])->assertOk()
            ->assertJsonPath('skor', 1.25)
            ->assertJsonPath('status', 'BELUM LAYAK PROMO')
            ->assertJsonPath('diskon', 1.25);
    }
}
