<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TransaksiControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_new_transaction_updates_customer_totals_and_records_decision(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::create([
            'nama' => 'TRANSACTION-CLIENT',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);

        $this->actingAs($user)
            ->post(route('transaksi.store'), [
                'pelanggan_id' => $pelanggan->id,
                'jumlah' => '50.00',
                'tanggal' => '2026-01-15',
                'catatan' => 'Pesanan baru',
            ])
            ->assertRedirect(route('transaksi.index'));
        $this->actingAs($user)
            ->post(route('transaksi.store'), [
                'pelanggan_id' => $pelanggan->id,
                'jumlah' => '25.00',
                'tanggal' => '2026-01-20',
                'catatan' => 'Pesanan kedua',
            ])
            ->assertRedirect(route('transaksi.index'));

        $this->assertDatabaseHas('transaksi', [
            'pelanggan_id' => $pelanggan->id,
            'user_id' => $user->id,
            'jumlah' => 50,
            'tanggal' => '2026-01-15 00:00:00',
            'catatan' => 'Pesanan baru',
        ]);
        $this->assertDatabaseHas('pelanggan', [
            'id' => $pelanggan->id,
            'total_belanja' => '75.00',
            'frekuensi' => 2,
        ]);
        $this->assertDatabaseHas('riwayat_keputusan', [
            'id_pelanggan' => $pelanggan->id,
            'periode' => '2026-01-01',
            'total_belanja_bulanan' => '75.00',
            'frekuensi_bulanan' => 2,
            'nilai_fuzzy' => '0.0000',
            'status_kelayakan' => 'BELUM LAYAK PROMO',
        ]);
        $this->assertDatabaseCount('transaksi', 2);

        $this->actingAs($user)
            ->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee('TRANSACTION-CLIENT');
    }

    public function test_invalid_transaction_amount_does_not_change_customer_or_create_records(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::create([
            'nama' => 'INVALID-TRANSACTION-CLIENT',
            'total_belanja' => 100,
            'frekuensi' => 2,
        ]);

        $this->actingAs($user)
            ->from(route('transaksi.index'))
            ->post(route('transaksi.store'), [
                'pelanggan_id' => $pelanggan->id,
                'jumlah' => '-1.00',
                'tanggal' => '2026-01-15',
            ])
            ->assertRedirect(route('transaksi.index'))
            ->assertSessionHasErrors('jumlah');

        $this->assertDatabaseHas('pelanggan', [
            'id' => $pelanggan->id,
            'total_belanja' => '100.00',
            'frekuensi' => 2,
        ]);
        $this->assertDatabaseCount('transaksi', 0);
        $this->assertDatabaseCount('riwayat_keputusan', 0);
    }
}
