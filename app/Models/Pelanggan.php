<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = ['nama', 'no_wa', 'total_belanja', 'frekuensi'];

    public $timestamps = false;

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function keputusan(): HasMany
    {
        return $this->hasMany(RiwayatKeputusan::class, 'id_pelanggan');
    }

    public static function whatsappUrl(?string $noWa, string $message): ?string
    {
        $nomor = preg_replace('/\D+/', '', $noWa ?? '') ?? '';

        if ($nomor === '') {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        return 'https://wa.me/'.$nomor.'?text='.rawurlencode($message);
    }
}
