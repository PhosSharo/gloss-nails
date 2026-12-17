@php
    $user = auth()->user();
    $productsActive = request()->routeIs('admin.products.*');
    $categoriesActive = request()->routeIs('admin.categories.*');
@endphp

<div class="admin-sidebar__lockup">
    <a href="{{ route('admin.products.index') }}" class="admin-sidebar__brand">
        <span class="admin-sidebar__serif">Gloss Nails</span>
        <span class="admin-sidebar__tag">ADMIN</span>
    </a>
    <p class="admin-sidebar__subtitle">Manajemen Katalog</p>
</div>

@if ($user)
    <div class="admin-sidebar__user">
        <p class="admin-sidebar__user-name">{{ $user->name }}</p>
        <p class="admin-sidebar__user-email">{{ $user->email }}</p>
    </div>
@endif

<nav class="admin-sidebar__nav" aria-label="Navigasi admin">
    <a href="{{ route('admin.products.index') }}" @class(['admin-sidebar__link', 'is-active' => $productsActive])>
        <span>Produk</span>
        <span class="admin-sidebar__badge tabular-nums">{{ $adminNavCounts['products'] ?? 0 }}</span>
    </a>
    <a href="{{ route('admin.categories.index') }}" @class(['admin-sidebar__link', 'is-active' => $categoriesActive])>
        <span>Kategori</span>
        <span class="admin-sidebar__badge tabular-nums">{{ $adminNavCounts['categories'] ?? 0 }}</span>
    </a>
</nav>

<div class="admin-sidebar__footer">
    <a href="{{ url('/') }}" class="admin-sidebar__utility" target="_blank" rel="noopener noreferrer">Lihat Toko ↗</a>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="admin-sidebar__utility admin-sidebar__utility--button">Keluar</button>
    </form>
</div>
