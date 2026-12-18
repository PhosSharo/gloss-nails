<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#181516">
    <title>Masuk — Gloss Nails Admin</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-login-page">
    <div class="admin-login-page__canvas">
        <aside class="admin-login-page__aside" aria-hidden="true">
            <p class="admin-login-page__aside-brand">
                <x-brand-logo alt="Gloss Nails" variant="dark" class="h-7 w-auto object-contain md:h-8" />
                <span class="admin-sidebar__tag">ADMIN</span>
            </p>
            <p class="admin-login-page__aside-copy">Manajemen katalog press-on nails — cepat, ringkas, siap toko.</p>
        </aside>

        <div class="admin-login-page__main">
            <div class="admin-login-card">
                <p class="admin-login-card__eyebrow">Panel Admin</p>
                <h1 class="admin-login-card__title">Masuk</h1>

                <form method="POST" action="{{ route('admin.login') }}" class="admin-login-card__form">
                    @csrf

                    <div class="admin-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                        @error('email')
                            <p class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="admin-field">
                        <label for="password">Kata Sandi</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                        @error('password')
                            <p class="admin-field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="admin-btn admin-btn--ink w-full">MASUK</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
