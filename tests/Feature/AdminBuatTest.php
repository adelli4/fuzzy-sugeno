<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminBuatTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_command_creates_an_administrator_with_a_hashed_password(): void
    {
        $this->artisan('admin:buat')
            ->expectsQuestion('Nama admin', 'Admin Uji')
            ->expectsQuestion('Email admin', 'ADMIN@example.test')
            ->expectsQuestion('Kata sandi admin (minimal 12 karakter)', 'kata-sandi-admin')
            ->expectsQuestion('Ulangi kata sandi', 'kata-sandi-admin')
            ->assertSuccessful();

        $admin = User::query()->where('email', 'admin@example.test')->sole();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('kata-sandi-admin', $admin->password));
    }
}
