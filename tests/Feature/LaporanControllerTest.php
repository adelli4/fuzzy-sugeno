<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LaporanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_report_filters_using_only_each_customers_latest_decision(): void
    {
        $user = User::factory()->create();
        $pelangganLayak = Pelanggan::create([
            'nama' => 'REPORT-ELIGIBLE',
            'total_belanja' => 300,
            'frekuensi' => 4,
        ]);
        $pelangganTidakLayak = Pelanggan::create([
            'nama' => 'REPORT-NOT-ELIGIBLE',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);

        DB::table('riwayat_keputusan')->insert([
            [
                'id_pelanggan' => $pelangganLayak->id,
                'nilai_fuzzy' => 0,
                'status_kelayakan' => 'BELUM LAYAK PROMO',
                'diskon' => 0,
                'tanggal' => '2026-01-01 10:00:00',
            ],
            [
                'id_pelanggan' => $pelangganLayak->id,
                'nilai_fuzzy' => 10,
                'status_kelayakan' => 'LAYAK MENDAPATKAN PROMO',
                'diskon' => 10,
                'tanggal' => '2026-01-02 10:00:00',
            ],
            [
                'id_pelanggan' => $pelangganTidakLayak->id,
                'nilai_fuzzy' => 0,
                'status_kelayakan' => 'BELUM LAYAK PROMO',
                'diskon' => 0,
                'tanggal' => '2026-01-02 10:00:00',
            ],
        ]);

        $this->actingAs($user)
            ->get(route('laporan.index', ['status' => 'LAYAK MENDAPATKAN PROMO']))
            ->assertOk()
            ->assertSee('REPORT-ELIGIBLE')
            ->assertDontSee('REPORT-NOT-ELIGIBLE');
    }

    public function test_csv_export_prefixes_formula_like_customer_codes(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::create([
            'nama' => '=1+1',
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
            ->get(route('laporan.export'))
            ->assertDownload('laporan-kelayakan-diskon.csv')
            ->assertStreamedContent(
                "\"Kode pelanggan\",Periode,\"Total belanja bulanan (IDR)\",\"Frekuensi bulanan\",\"Hasil Sugeno persen\",Status,\"Diskon persen\",\"Tanggal keputusan\"\n"
                ."\"\t=1+1\",2026-01-01,100,2,0,\"BELUM LAYAK PROMO\",0,\"2026-01-01 10:00:00\"\n"
            );
    }
}
