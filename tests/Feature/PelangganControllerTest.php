<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PelangganControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_customer_list_shows_range_and_accepts_page_size(): void
    {
        $user = User::factory()->create();
        $this->createCustomersWithDecisions(55);

        $this->actingAs($user)
            ->get(route('pelanggan.index', ['per_page' => 50]))
            ->assertOk()
            ->assertSee('Menampilkan 1–50 dari 55 data')
            ->assertSee('name="per_page"', false)
            ->assertSee('value="50" selected', false)
            ->assertSee('page=2', false);
    }

    public function test_customer_list_preserves_search_and_page_size_and_redirects_out_of_range_page(): void
    {
        $user = User::factory()->create();
        $this->createCustomersWithDecisions(45);

        $this->actingAs($user)
            ->get(route('pelanggan.index', ['cari' => 'PAGE-', 'per_page' => 20]))
            ->assertOk()
            ->assertSee('name="cari" value="PAGE-"', false)
            ->assertSee('cari=PAGE-', false)
            ->assertSee('per_page=20', false)
            ->assertSee('name="page"', false);

        $this->actingAs($user)
            ->get(route('pelanggan.index', ['cari' => 'PAGE-', 'per_page' => 20, 'page' => 99]))
            ->assertRedirect(route('pelanggan.index', [
                'cari' => 'PAGE-',
                'per_page' => 20,
                'page' => 3,
            ]));
    }

    public function test_customer_import_form_includes_hidden_csv_preview_until_a_file_is_selected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('pelanggan.impor-form'))
            ->assertOk()
            ->assertSee('id="berkas"', false)
            ->assertSee('id="csv-preview"', false)
            ->assertSee('id="import-submit"', false)
            ->assertSee('hidden disabled', false);
    }

    public function test_csv_import_updates_customer_aggregates_without_fabricating_transactions(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent(
            'pelanggan.csv',
            "kode,periode,total_belanja_bulanan,frekuensi_bulanan\nCSV-CLIENT,2026-01,100000,2\nCSV-CLIENT,2026-02,120000,3\n,2026-02,10000,1\n"
        );

        $this->actingAs($user)
            ->post(route('pelanggan.impor'), ['berkas' => $file])
            ->assertRedirect()
            ->assertSessionHas('pesan', '2 data diproses, 1 baris dilewati.');

        $this->assertDatabaseHas('pelanggan', [
            'nama' => 'CSV-CLIENT',
            'total_belanja' => '120000.00',
            'frekuensi' => 3,
        ]);
        $this->assertDatabaseCount('pelanggan', 1);
        $this->assertDatabaseCount('riwayat_keputusan', 2);
        $this->assertDatabaseHas('riwayat_keputusan', [
            'id_pelanggan' => 1,
            'periode' => '2026-01-01',
            'total_belanja_bulanan' => '100000.00',
            'frekuensi_bulanan' => 2,
        ]);
        $this->assertDatabaseHas('riwayat_keputusan', [
            'id_pelanggan' => 1,
            'periode' => '2026-02-01',
            'total_belanja_bulanan' => '120000.00',
            'frekuensi_bulanan' => 3,
        ]);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_customer_list_escapes_customer_supplied_html(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::create([
            'nama' => '<script>alert(1)</script>',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);
        DB::table('riwayat_keputusan')->insert([
            'id_pelanggan' => $pelanggan->id,
            'periode' => '2026-01-01',
            'total_belanja_bulanan' => 100,
            'frekuensi_bulanan' => 2,
            'nilai_fuzzy' => 0,
            'status_kelayakan' => 'BELUM LAYAK PROMO',
            'diskon' => 0,
            'tanggal' => '2026-01-01 10:00:00',
        ]);

        $this->actingAs($user)
            ->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_customer_detail_displays_expected_sugeno_score_and_rules(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::create([
            'nama' => '13021',
            'total_belanja' => 691670,
            'frekuensi' => 2,
        ]);
        DB::table('riwayat_keputusan')->insert([
            'id_pelanggan' => $pelanggan->id,
            'periode' => '2026-12-01',
            'total_belanja_bulanan' => 691670,
            'frekuensi_bulanan' => 2,
            'nilai_fuzzy' => 12.2918,
            'status_kelayakan' => 'LAYAK MENDAPATKAN PROMO',
            'diskon' => 12.29,
            'tanggal' => '2026-12-24 10:00:00',
        ]);

        $this->actingAs($user)
            ->get(route('pelanggan.show', $pelanggan))
            ->assertOk()
            ->assertSee('12,29')
            ->assertSee('LAYAK MENDAPATKAN PROMO')
            ->assertSee('Aturan dan defuzzifikasi Sugeno');
    }

    public function test_customer_with_whatsapp_receives_a_voucher_link_when_eligible(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('pelanggan.store'), [
                'nama' => 'WA-CLIENT',
                'no_wa' => '081234567890',
                'total_belanja' => 850000,
                'frekuensi' => 5,
                'periode' => now()->format('Y-m'),
            ])
            ->assertRedirect();

        $pelanggan = Pelanggan::query()->where('nama', 'WA-CLIENT')->firstOrFail();
        $keputusan = DB::table('riwayat_keputusan')
            ->where('id_pelanggan', $pelanggan->id)
            ->first();

        $this->assertDatabaseHas('pelanggan', [
            'id' => $pelanggan->id,
            'no_wa' => '081234567890',
        ]);
        $this->assertDatabaseHas('riwayat_keputusan', [
            'id_pelanggan' => $pelanggan->id,
            'kategori_promo' => 'Diskon Khusus',
            'kode_voucher' => $keputusan->kode_voucher,
        ]);

        $this->get(route('pelanggan.show', $pelanggan))
            ->assertOk()
            ->assertSee($keputusan->kode_voucher)
            ->assertSee('https://wa.me/6281234567890?text=', false);
    }

    public function test_customer_rejects_an_invalid_whatsapp_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('pelanggan.store'), [
                'nama' => 'INVALID-WA',
                'no_wa' => 'nomor-salah',
                'total_belanja' => 850000,
                'frekuensi' => 5,
                'periode' => now()->format('Y-m'),
            ])
            ->assertSessionHasErrors('no_wa');

        $this->assertDatabaseCount('pelanggan', 0);
    }

    private function createCustomersWithDecisions(int $count): void
    {
        for ($number = 1; $number <= $count; $number++) {
            $pelanggan = Pelanggan::create([
                'nama' => sprintf('PAGE-%03d', $number),
                'total_belanja' => 100,
                'frekuensi' => 2,
            ]);

            DB::table('riwayat_keputusan')->insert([
                'id_pelanggan' => $pelanggan->id,
                'periode' => '2026-01-01',
                'total_belanja_bulanan' => 100,
                'frekuensi_bulanan' => 2,
                'nilai_fuzzy' => 0,
                'status_kelayakan' => 'BELUM LAYAK PROMO',
                'diskon' => 0,
                'tanggal' => '2026-01-01 10:00:00',
            ]);
        }
    }
}
