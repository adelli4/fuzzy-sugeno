<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\GoogleOAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(
        private readonly GoogleOAuthService $google
    ) {}

    public function create(): View
    {
        return view('auth.daftar', [
            'googleTersedia' => $this->google->tersedia(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $isian = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        $email = Str::lower($isian['email']);
        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($user !== null) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar. Silakan masuk.',
            ]);
        }

        $user = User::create([
            'name' => $isian['name'],
            'email' => $email,
            'password' => $isian['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('hitung.index'))
            ->with('pesan', 'Pendaftaran berhasil. Selamat datang, '.$user->name.'.');
    }
}
