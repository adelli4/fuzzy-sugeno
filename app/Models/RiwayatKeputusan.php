<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatKeputusan extends Model
{
    protected $table = 'riwayat_keputusan';

    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan',
        'periode',
        'total_belanja_bulanan',
        'frekuensi_bulanan',
        'nilai_fuzzy',
        'status_kelayakan',
        'diskon',
        'kategori_promo',
        'kode_voucher',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'periode' => 'date',
            'total_belanja_bulanan' => 'decimal:2',
            'frekuensi_bulanan' => 'integer',
            'nilai_fuzzy' => 'decimal:4',
            'tanggal' => 'datetime',
        ];
    }

    public function formatTanggalLokal(): ?string
    {
        if ($this->tanggal === null) {
            return null;
        }

        return $this->tanggal
            ->timezone('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('d F Y, H.i').' WIB';
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }
}
