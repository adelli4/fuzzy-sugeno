<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Daftar · PromoPas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-canvas font-sans text-ink antialiased">
<main class="mx-auto flex w-full max-w-xl flex-1 items-center px-4 py-8 sm:px-6">
    <section class="surface-card w-full p-6 sm:p-9" aria-labelledby="register-heading">
        <a href="{{ route('login') }}" class="mb-8 inline-flex items-center gap-3" aria-label="PromoPas">
            <span class="grid h-10 w-10 place-items-center border-2 border-ink bg-accent text-white" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m7 17 10-10M8 8h.01M16 16h.01"/>
                    <circle cx="8" cy="8" r="2"/>
                    <circle cx="16" cy="16" r="2"/>
                </svg>
            </span>
            <span>
                <strong class="block text-base font-bold tracking-[-0.035em]">PromoPas</strong>
                <small class="text-xs text-slate-600">Rekomendasi promo pelanggan</small>
            </span>
        </a>

        <h1 id="register-heading" class="text-4xl font-black leading-[1] tracking-[-0.055em] sm:text-5xl">Daftar untuk mengikuti uji coba.</h1>
        <p class="page-lead mt-3 text-slate-700">Buat akun dengan nama atau kode responden, email, dan kata sandi.</p>

        @if ($errors->any())
            <div class="mt-5 border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-950" role="alert">{{ $errors->first() }}</div>
        @endif

        <form class="mt-6 space-y-5" method="post" action="{{ route('daftar.store') }}">
            @csrf
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold">Nama atau kode responden</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" autocomplete="name" required autofocus
                       class="min-h-12 w-full rounded-lg border border-slate-300 px-3 text-base focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent"
                       placeholder="Contoh: R-01">
                <p class="mt-2 text-sm text-slate-600">Gunakan nama asli atau nama pilihan Anda, misalnya R-01.</p>
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required
                       class="min-h-12 w-full rounded-lg border border-slate-300 px-3 text-base focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required
                           class="min-h-12 w-full rounded-lg border border-slate-300 px-3 pr-12 text-base focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                    <button type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false"
                            class="absolute inset-y-0 right-0 grid h-12 w-12 place-items-center text-slate-600 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                        <svg data-password-eye viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6-9.75-6-9.75-6Z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                        <svg data-password-eye-off viewBox="0 0 24 24" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18m-8.2-8.2a2 2 0 0 0 2.8 2.8M9.9 5.1A10.7 10.7 0 0 1 12 4.9c5.4 0 8.6 4.3 9.5 6.1a1.8 1.8 0 0 1 0 2m-3.1 3.1A10.3 10.3 0 0 1 12 19.1c-5.4 0-8.6-4.3-9.5-6.1a1.8 1.8 0 0 1 0-2 12.8 12.8 0 0 1 2.9-3.5"/>
                        </svg>
                    </button>
                </div>
                <p class="mt-2 text-sm text-slate-600">Gunakan minimal 8 karakter.</p>
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Ulangi kata sandi</label>
                <div class="relative">
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required
                           class="min-h-12 w-full rounded-lg border border-slate-300 px-3 pr-12 text-base focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent">
                    <button type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false"
                            class="absolute inset-y-0 right-0 grid h-12 w-12 place-items-center text-slate-600 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                        <svg data-password-eye viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6-9.75-6-9.75-6Z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                        <svg data-password-eye-off viewBox="0 0 24 24" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18m-8.2-8.2a2 2 0 0 0 2.8 2.8M9.9 5.1A10.7 10.7 0 0 1 12 4.9c5.4 0 8.6 4.3 9.5 6.1a1.8 1.8 0 0 1 0 2m-3.1 3.1A10.3 10.3 0 0 1 12 19.1c-5.4 0-8.6-4.3-9.5-6.1a1.8 1.8 0 0 1 0-2 12.8 12.8 0 0 1 2.9-3.5"/>
                        </svg>
                    </button>
                </div>
            </div>
            <button type="submit" data-loading class="neo-button min-h-12 w-full border-[3px] border-ink bg-accent px-4 text-base font-black text-white">Daftar dan lanjutkan</button>
        </form>

        @if ($googleTersedia)
            <div class="my-5 flex items-center gap-3 text-xs text-slate-500"><span class="h-px flex-1 bg-slate-200"></span>atau<span class="h-px flex-1 bg-slate-200"></span></div>
            <a href="{{ route('google.redirect') }}" class="neo-button inline-flex min-h-12 w-full items-center justify-center border-[3px] border-ink bg-white px-4 text-base font-black text-ink">Daftar dengan Google</a>
        @endif

        <p class="mt-6 border-t border-line pt-5 text-center text-sm text-slate-700">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-ink underline decoration-accent underline-offset-4 hover:text-accent">Masuk</a>
        </p>
    </section>
</main>
@include('layouts.footer')
</body>
</html>
