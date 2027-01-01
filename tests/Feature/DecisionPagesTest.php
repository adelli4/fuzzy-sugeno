<?php

namespace Tests\Feature;

use App\Models\RiwayatKeputusan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DecisionPagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authenticated_user_can_understand_calculation_inputs(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('hitung.index'));

        $response->assertOk()
            ->assertSee('Bingung Menentukan')
            ->assertDontSee('Sistem Pakar')
            ->assertSee('Proyek mini ini menyimulasikan studi kasus toko online')
            ->assertSee('Metode inferensi fuzzy Sugeno')
            ->assertSee('Simulasi Fuzzy Sugeno')
            ->assertSee('Nama pelanggan')
            ->assertSee('Nama ini digunakan untuk mengenali')
            ->assertSee('Gunakan contoh data')
            ->assertSee('Periode data')
            ->assertDontSee('Aplikasi untuk uji coba responden')
            ->assertSee('Total belanja bulanan')
            ->assertSee('Jumlah transaksi bulanan')
            ->assertDontSee('<footer class="hidden', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_authenticated_user_can_read_fuzzy_parameters_and_rules(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('aturan.index'));

        $response->assertOk()
            ->assertSee('Metode dan Aturan Promo')
            ->assertSee('simulasi rekomendasi promo pada studi kasus toko online')
            ->assertSee('Fuzzy Sugeno orde nol')
            ->assertSee('Apa arti angka-angka ini?')
            ->assertSee('Fuzzy Sugeno dipilih karena nilai belanja')
            ->assertSee('Belanja di antara Rp')
            ->assertSee('Lihat kurva pengelompokan')
            ->assertSee('Di grafik, 0 berarti tidak cocok, angka 1 berarti cocok sepenuhnya')
            ->assertSee('Kurva total belanja bulanan')
            ->assertSee('Kurva frekuensi transaksi bulanan')
            ->assertSee('Bagaimana rekomendasi dihitung?')
            ->assertSee('Nilai diskon untuk setiap kombinasi')
            ->assertSee('Kekuatan aturan')
            ->assertSee('Pada metode Fuzzy Sugeno orde nol, setiap aturan memiliki nilai diskon tetap (z).')
            ->assertSee('role="img"', false)
            ->assertSee('Ambang kelayakan promo')
            ->assertSee('asumsi kebijakan pada simulasi ini, bukan nilai baku Fuzzy Sugeno');
    }

    public function test_calculation_result_and_history_explain_the_saved_decision(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('hitung.proses'), [
                'nama' => 'Pelanggan Uji',
                'total_belanja' => 0,
                'frekuensi' => 0,
            ])
            ->assertRedirect();

        $decision = RiwayatKeputusan::query()->with('pelanggan')->sole();

        $this->assertDatabaseHas('riwayat_keputusan', [
            'id' => $decision->id,
            'frekuensi_bulanan' => 0,
            'status_kelayakan' => 'BELUM LAYAK PROMO',
        ]);

        $this->get(route('hitung.hasil', $decision))
            ->assertOk()
            ->assertSee('Mengapa hasil ini muncul?')
            ->assertSee('Kecocokan data dengan himpunan fuzzy')
            ->assertSee('Sedikit')
            ->assertSee('Cukup')
            ->assertSee('0,00%');

        $this->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Pelanggan Uji')
            ->assertSee('Total perhitungan')
            ->assertSee('Tidak Layak')
            ->assertSee('Belum layak');
    }
}
