<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#181516">
    <title>@yield('title', 'Admin') — Gloss Nails</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-app text-ink">
    <aside class="admin-sidebar" aria-label="Panel admin">
        @include('admin.partials.sidebar-nav')
    </aside>

    <header class="admin-mobile-bar">
        <button type="button" class="admin-mobile-bar__menu lg:hidden" aria-expanded="false" aria-controls="admin-nav-drawer" data-admin-nav-open>
            <span class="sr-only">Buka menu</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.5"/></svg>
        </button>
        <a href="{{ route('admin.products.index') }}" class="admin-mobile-bar__title">
            <x-brand-logo alt="Gloss Nails" variant="dark" class="h-7 w-auto object-contain md:h-8" />
            <span class="admin-sidebar__tag">ADMIN</span>
        </a>
    </header>

    <div class="admin-drawer" id="admin-nav-drawer" hidden data-admin-nav-drawer>
        <div class="admin-drawer__backdrop" data-admin-nav-close tabindex="-1"></div>
        <aside class="admin-drawer__panel admin-sidebar admin-sidebar--drawer" aria-label="Menu admin">
            <button type="button" class="admin-drawer__close" data-admin-nav-close>Tutup</button>
            @include('admin.partials.sidebar-nav')
        </aside>
    </div>

    <div class="admin-workspace">
        @if (session('status'))
            <div class="admin-flash admin-flash--ok" role="status" data-admin-flash>
                <p>{{ session('status') }}</p>
                <button type="button" class="admin-flash__dismiss" data-admin-flash-dismiss aria-label="Tutup">×</button>
            </div>
        @endif

        @if (session('error'))
            <div class="admin-flash admin-flash--error" role="alert" data-admin-flash>
                <p>{{ session('error') }}</p>
                <button type="button" class="admin-flash__dismiss" data-admin-flash-dismiss aria-label="Tutup">×</button>
            </div>
        @endif

        <main class="admin-main">
            @yield('content')
        </main>
    </div>

    <script>
        document.querySelectorAll('[data-admin-flash-dismiss]').forEach((btn) => {
            btn.addEventListener('click', () => btn.closest('[data-admin-flash]')?.remove());
        });
        const drawer = document.querySelector('[data-admin-nav-drawer]');
        const openBtn = document.querySelector('[data-admin-nav-open]');
        const closeEls = document.querySelectorAll('[data-admin-nav-close]');
        const setDrawer = (open) => {
            if (!drawer || !openBtn) return;
            drawer.hidden = !open;
            openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.classList.toggle('admin-drawer-open', open);
        };
        openBtn?.addEventListener('click', () => setDrawer(true));
        closeEls.forEach((el) => el.addEventListener('click', () => setDrawer(false)));
    </script>
    @stack('scripts')
</body>
</html>
