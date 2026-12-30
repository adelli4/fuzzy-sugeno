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
            ->assertSee('Kelayakan Promo dan Diskon Toko Online')
            ->assertDontSee('Sistem Pakar')
            ->assertSee('Studi kasus:')
            ->assertSee('penentuan kelayakan promo dan besaran diskon pelanggan')
            ->assertSee('Nama atau kode responden')
            ->assertSee('nama asli atau nama pilihan')
            ->assertSee('R-01')
            ->assertSee('promo-illustration.svg')
            ->assertSee('Gunakan contoh data')
            ->assertSee('Metode dan pengujian')
            ->assertSee('Data pengujian: 10 sampel pelanggan')
            ->assertSee('Riwayat perhitungan')
            ->assertSee('Tingkat Promo')
            ->assertSee('Metode & Aturan')
            ->assertSee('Periode data')
            ->assertSee('Apa yang dinilai?')
            ->assertSee('Sedikit sampai angka ini')
            ->assertDontSee('Aplikasi untuk uji coba responden')
            ->assertSee('Total belanja bulanan')
            ->assertSee('Jumlah transaksi bulanan')
            ->assertSee('aria-label="Navigasi bawah"', false)
            ->assertDontSee('<footer class="hidden', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_authenticated_user_can_read_fuzzy_parameters_and_rules(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('aturan.index'));

        $response->assertOk()
            ->assertSee('Metode dan Aturan Promo')
            ->assertSee('Promo tidak ditentukan dari')
            ->assertSee('Fuzzy Sugeno orde nol')
            ->assertSee('Apa arti angka-angka ini?')
            ->assertSee('total belanja berada di antara Rp')
            ->assertSee('Lihat kurva pengelompokan')
            ->assertSee('Di grafik, 0 berarti tidak cocok, angka 1 berarti cocok sepenuhnya')
            ->assertSee('Kurva total belanja bulanan')
            ->assertSee('Kurva frekuensi transaksi bulanan')
            ->assertSee('Bagaimana rekomendasi dihitung?')
            ->assertSee('Nilai diskon untuk setiap kombinasi')
            ->assertSee('Kekuatan aturan')
            ->assertSee('Pada metode Fuzzy Sugeno orde nol, setiap aturan memiliki nilai diskon tetap (z).')
            ->assertSee('role="img"', false)
            ->assertSee('Ambang kelayakan promo');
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
