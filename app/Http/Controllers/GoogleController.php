<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\GoogleOAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleController extends Controller
{
    private const KUNCI_STATE = 'google_state';

    public function __construct(
        private readonly GoogleOAuthService $google
    ) {}

    public function redirect(): RedirectResponse
    {
        if (! $this->google->tersedia()) {
            return redirect()->route('login')->withErrors([
                'google' => 'Masuk dengan Google belum aktif. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di .env, atau masuk memakai email.',
            ]);
        }

        $state = Str::random(40);
        session([self::KUNCI_STATE => $state]);

        return redirect()->away($this->google->urlOtorisasi($state));
    }

    public function callback(Request $request): RedirectResponse
    {
        $state = (string) $request->session()->pull(self::KUNCI_STATE, '');

        if ($state === '' || ! hash_equals($state, (string) $request->query('state', ''))) {
            return redirect()->route('login')->withErrors([
                'google' => 'Sesi masuk Google sudah tidak berlaku. Silakan coba lagi.',
            ]);
        }

        if ($request->filled('error') || ! $request->filled('code')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Masuk dengan Google dibatalkan.',
            ]);
        }

        try {
            $profil = $this->google->ambilProfil((string) $request->query('code'));
        } catch (RuntimeException $exception) {
            report($exception);

            return redirect()->route('login')->withErrors([
                'google' => 'Google tidak dapat memverifikasi akun. Silakan coba lagi.',
            ]);
        }

        $user = User::query()->where('google_id', $profil['google_id'])->first();

        if ($user === null) {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$profil['email']])
                ->first();

            if ($user !== null && $user->google_id !== null && $user->google_id !== $profil['google_id']) {
                return redirect()->route('login')->withErrors([
                    'google' => 'Akun Google tidak cocok dengan akun yang sudah terhubung.',
                ]);
            }

            if ($user === null) {
                $user = User::create([
                    'name' => $profil['nama'],
                    'email' => $profil['email'],
                    'google_id' => $profil['google_id'],
                    'email_verified_at' => now(),
                    'password' => Str::password(40),
                ]);
            }
        }

        $updates = [];

        if ($user->google_id === null) {
            $updates['google_id'] = $profil['google_id'];
        }

        if (! $user->sudahTerverifikasi()) {
            $updates['email_verified_at'] = now();
        }

        if ($updates !== []) {
            $user->update($updates);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('hitung.index'));
    }
}
