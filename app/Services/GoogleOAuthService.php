<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * OAuth 2.0 Authorization Code flow ke Google (tanpa paket tambahan).
 */
class GoogleOAuthService
{
    private const ALAMAT_OTORISASI = 'https://accounts.google.com/o/oauth2/v2/auth';

    private const ALAMAT_TOKEN = 'https://oauth2.googleapis.com/token';

    private const ALAMAT_PROFIL = 'https://www.googleapis.com/oauth2/v3/userinfo';

    public function tersedia(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    public function redirectUri(): string
    {
        $redirect = config('services.google.redirect');

        return filled($redirect) ? (string) $redirect : route('google.callback');
    }

    public function urlOtorisasi(string $state): string
    {
        return self::ALAMAT_OTORISASI.'?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
            'access_type' => 'online',
        ]);
    }

    /**
     * Tukar authorization code menjadi profil pengguna Google.
     *
     * @return array{google_id: string, email: string, nama: string}
     */
    public function ambilProfil(string $kode): array
    {
        $token = Http::asForm()->timeout(15)->post(self::ALAMAT_TOKEN, [
            'code' => $kode,
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $this->redirectUri(),
            'grant_type' => 'authorization_code',
        ]);

        $accessToken = $token->json('access_token');

        if (! $token->successful() || ! is_string($accessToken) || $accessToken === '') {
            throw new RuntimeException('Google menolak permintaan masuk.');
        }

        $profil = Http::withToken($accessToken)->timeout(15)->get(self::ALAMAT_PROFIL);
        $email = $profil->json('email');
        $googleId = $profil->json('sub');
        $emailVerified = $profil->json('email_verified');

        if (! $profil->successful() || ! is_string($email) || ! is_string($googleId) || $emailVerified !== true) {
            throw new RuntimeException('Profil Google tidak dapat dibaca.');
        }

        return [
            'google_id' => $googleId,
            'email' => Str::lower($email),
            'nama' => (string) ($profil->json('name') ?? Str::before($email, '@')),
        ];
    }
}
