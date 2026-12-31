<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_account_settings(): void
    {
        $this->get(route('akun.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_update_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.test',
        ]);

        $this->actingAs($user)
            ->patch(route('akun.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.test',
            ])
            ->assertRedirect()
            ->assertSessionHas('pesan');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@example.test',
        ]);
    }

    public function test_user_cannot_change_password_with_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'kata-sandi-lama',
        ]);

        $this->actingAs($user)
            ->patch(route('akun.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'salah',
                'password' => 'kata-sandi-baru',
                'password_confirmation' => 'kata-sandi-baru',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('kata-sandi-lama', $user->fresh()->password));
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'kata-sandi-lama',
        ]);

        $this->actingAs($user)
            ->patch(route('akun.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'kata-sandi-lama',
                'password' => 'kata-sandi-baru',
                'password_confirmation' => 'kata-sandi-baru',
            ])
            ->assertRedirect()
            ->assertSessionHas('pesan');

        $this->assertTrue(Hash::check('kata-sandi-baru', $user->fresh()->password));
    }
}
