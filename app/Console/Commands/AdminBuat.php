<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class AdminBuat extends Command
{
    protected $signature = 'admin:buat';

    protected $description = 'Buat akun administrator untuk sistem';

    public function handle(): int
    {
        $name = $this->ask('Nama admin');
        $email = mb_strtolower(trim($this->ask('Email admin')));

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            ]
        );

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi admin (minimal 12 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');
        $passwordValidator = Validator::make(
            ['password' => $password, 'password_confirmation' => $confirmation],
            ['password' => ['required', 'string', 'min:12', 'same:password_confirmation']]
        );

        if ($passwordValidator->fails()) {
            $this->components->error($passwordValidator->errors()->first());

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->components->info('Akun admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
