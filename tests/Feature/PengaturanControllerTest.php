<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PengaturanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_settings_page_shows_editable_parameters_and_the_nine_rule_matrix(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('pengaturan.index'))
            ->assertOk()
            ->assertSee('Basis aturan Sugeno')
            ->assertSee('Belanja / Frekuensi')
            ->assertSee('Jarang')
            ->assertSee('Sering')
            ->assertSee('Tidak Layak')
            ->assertSee('Diskon Reguler')
            ->assertSee('Diskon Khusus')
            ->assertSee('Diskon VIP')
            ->assertSee('30%')
            ->assertSee('Simpan parameter')
            ->assertSee('name="frekuensi_min"', false)
            ->assertSee('rule-matrix__output--none')
            ->assertSee('rule-matrix__output--standard')
            ->assertSee('rule-matrix__output--top')
            ->assertSee('R9')
            ->assertDontSee('name="hasil_diskon"', false);

        $this->assertDatabaseCount('aturan_fuzzy', 9);
        $this->assertDatabaseHas('aturan_fuzzy', [
            'kondisi_belanja' => 'banyak',
            'kondisi_frekuensi' => 'sering',
            'hasil_diskon' => 30,
        ]);
    }

    public function test_updated_parameters_drive_the_next_sugeno_calculation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('pengaturan.update'), [
                'frekuensi_min' => 3,
                'frekuensi_mid' => 5,
                'frekuensi_max' => 7,
                'belanja_min' => 300000,
                'belanja_mid' => 800000,
                'belanja_max' => 1300000,
                'diskon_z0' => 0,
                'diskon_z1' => 12,
                'diskon_z2' => 24,
                'diskon_z3' => 36,
            ])
            ->assertRedirect(route('pengaturan.index'))
            ->assertSessionHas('pesan');

        $this->assertDatabaseHas('pengaturan_fuzzy', [
            'frekuensi_min' => 3,
            'frekuensi_mid' => 5,
            'frekuensi_max' => 7,
            'belanja_mid' => '800000.00',
            'diskon_z3' => 36,
        ]);
        $this->assertDatabaseHas('aturan_fuzzy', [
            'kondisi_belanja' => 'banyak',
            'kondisi_frekuensi' => 'sering',
            'hasil_diskon' => 36,
        ]);

        $this->postJson(route('fuzzy.preview'), [
            'nama' => 'Nadia Putri',
            'total_belanja' => 1300000,
            'frekuensi' => 8,
        ])->assertOk()
            ->assertJsonPath('diskon', 36)
            ->assertJsonPath('kategori_promo', 'Diskon VIP');
    }

    public function test_settings_reject_unordered_breakpoints_without_saving_changes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('pengaturan.update'), [
                'frekuensi_min' => 2,
                'frekuensi_mid' => 4,
                'frekuensi_max' => 6,
                'belanja_min' => 600000,
                'belanja_mid' => 200000,
                'belanja_max' => 1000000,
                'diskon_z0' => 0,
                'diskon_z1' => 10,
                'diskon_z2' => 20,
                'diskon_z3' => 30,
            ])
            ->assertSessionHasErrors('belanja_mid');

        $this->assertDatabaseHas('pengaturan_fuzzy', [
            'belanja_min' => '200000.00',
            'belanja_mid' => '600000.00',
        ]);
    }
}
