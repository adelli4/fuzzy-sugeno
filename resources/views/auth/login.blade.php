<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Sistem Kelayakan Diskon</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/workspace.css') }}">
</head>
<body class="login-page">
<main class="login-shell">
    <section class="login-panel" aria-labelledby="login-heading">
        <a class="login-brand" href="{{ route('login') }}" aria-label="Sistem Kelayakan Diskon">
            <span class="login-brand__mark" aria-hidden="true">%</span>
            <span class="login-brand__text">
                <strong>Sistem Kelayakan Diskon</strong>
                <small>Analisis pelanggan</small>
            </span>
        </a>
        <div class="login-heading">
            <h1 id="login-heading">Masuk ke sistem</h1>
            <p>Kelola data pelanggan dan hasil kelayakan promo.</p>
        </div>
        @if ($errors->any())
            <div class="notice notice--error" role="alert">{{ $errors->first() }}</div>
        @endif
        <form class="login-form" method="post" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <label class="login-remember">
                <input name="remember" type="checkbox" value="1" @checked(old('remember'))>
                Ingat saya
            </label>
            <button class="button" type="submit">Masuk ke dashboard</button>
        </form>
        <p class="login-footer">Akses khusus pengelola toko.</p>
    </section>
</main>
</body>
</html>
