<?php

namespace Tests\Unit\Policies;

use App\Models\RiwayatKeputusan;
use App\Models\User;
use App\Policies\RiwayatKeputusanPolicy;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RiwayatKeputusanPolicyTest extends TestCase
{
    public static function deletionPermissions(): array
    {
        return [
            'administrator' => [true, true],
            'regular user' => [false, false],
        ];
    }

    #[DataProvider('deletionPermissions')]
    public function test_only_administrators_can_delete_history(bool $isAdmin, bool $expected): void
    {
        $user = (new User())->forceFill(['is_admin' => $isAdmin]);
        $history = new RiwayatKeputusan();
        $policy = new RiwayatKeputusanPolicy();

        $this->assertSame($expected, $policy->delete($user, $history));
    }
}
