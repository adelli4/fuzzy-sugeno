<?php

namespace App\Policies;

use App\Models\RiwayatKeputusan;
use App\Models\User;

class RiwayatKeputusanPolicy
{
    public function delete(User $user, RiwayatKeputusan $riwayatKeputusan): bool
    {
        return $user->isAdmin();
    }
}
