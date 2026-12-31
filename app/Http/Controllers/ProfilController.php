<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('akun.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $isian = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        if (! empty($isian['password'])) {
            if (empty($isian['current_password']) || ! Hash::check($isian['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'Kata sandi saat ini tidak cocok.',
                ]);
            }
        }

        $user->update([
            'name' => $isian['name'],
            'email' => strtolower(trim($isian['email'])),
        ]);

        if (! empty($isian['password'])) {
            $user->update([
                'password' => $isian['password'],
            ]);
        }

        return back()->with('pesan', 'Pengaturan akun berhasil disimpan.');
    }
}
