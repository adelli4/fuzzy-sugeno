<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_render_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk untuk melihat rekomendasi promo.')
            ->assertSee('PromoPas')
            ->assertDontSee('Sistem Pakar')
            ->assertDontSee('promo-shopping.jpg')
            ->assertSee('Email')
            ->assertSee('Belum memiliki akun?')
            ->assertSee('Kata sandi')
            ->assertSee('data-password-eye', false)
            ->assertDontSee('Pada formulir, Anda boleh menggunakan nama asli atau nama pilihan.')
            ->assertDontSee('PromoPas · Fuzzy Sugeno orde nol');
    }

    public function test_guest_can_render_registration_page_for_respondents(): void
    {
        $this->get(route('daftar'))
            ->assertOk()
            ->assertSee('Nama atau kode responden')
            ->assertSee('Email')
            ->assertSee('R-01')
            ->assertSee('nama asli atau nama pilihan Anda')
            ->assertSee('Kata sandi')
            ->assertSee('Ulangi kata sandi')
            ->assertSee('data-password-eye', false)
            ->assertDontSee('Uji coba responden');
    }

    public function test_guest_can_register_with_password_without_otp(): void
    {
        $response = $this->post(route('daftar.store'), [
            'name' => 'R-01',
            'email' => 'responden@example.test',
            'password' => 'kata-sandi-rahasia',
            'password_confirmation' => 'kata-sandi-rahasia',
            'is_admin' => true,
        ]);

        $user = User::query()->where('email', 'responden@example.test')->sole();

        $response->assertRedirect(route('hitung.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->email_verified_at);
        $this->assertFalse($user->isAdmin());
        $this->assertTrue(Hash::check('kata-sandi-rahasia', $user->password));
    }

    public function test_guest_cannot_take_over_an_existing_unverified_account(): void
    {
        $user = User::factory()->unverified()->create([
            'email' => 'existing@example.test',
            'password' => 'original-password',
        ]);

        $this->from(route('daftar'))
            ->post(route('daftar.store'), [
                'name' => 'Nama Penyerang',
                'email' => 'existing@example.test',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertRedirect(route('daftar'))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('original-password', $user->fresh()->password));
        $this->assertGuest();
    }

    public function test_registration_rejects_mismatched_password_confirmation(): void
    {
        $this->from(route('daftar'))
            ->post(route('daftar.store'), [
                'name' => 'R-01',
                'email' => 'responden@example.test',
                'password' => 'kata-sandi-rahasia',
                'password_confirmation' => 'kata-sandi-berbeda',
            ])
            ->assertRedirect(route('daftar'))
            ->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_unverified_user_can_authenticate_with_email_and_password(): void
    {
        $user = User::factory()->unverified()->create([
            'password' => 'correct-password',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('hitung.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_otp_verification_route_is_not_available(): void
    {
        $this->get('/verifikasi')->assertNotFound();
    }

    public function test_invalid_credentials_return_a_login_error(): void
    {
        $user = User::factory()->create([
            'password' => 'correct-password',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
