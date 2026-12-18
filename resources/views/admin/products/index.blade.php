@extends('layouts.admin')

@section('title', 'Produk')

@php
    $filterQuery = function (?string $status = null) use ($filters): string {
        return route('admin.products.index', array_filter([
            'q' => $filters['q'] !== '' ? $filters['q'] : null,
            'kategori' => $filters['kategori'],
            'status' => $status,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $hasFilters = $filters['q'] !== '' || $filters['kategori'] !== null;
    $statusFilter = $filters['status'];

    if ($stats['hidden'] > 0) {
        $storeNote = $stats['hidden'].' produk masih disembunyikan dari toko.';
        $storeNoteAction = ['label' => 'Filter disembunyikan', 'url' => route('admin.products.index', ['status' => 'sembunyi'])];
    } elseif ($stats['without_shopee'] > 0) {
        $storeNote = $stats['without_shopee'].' produk belum punya link Shopee.';
        $storeNoteAction = ['label' => 'Lihat daftar produk', 'url' => route('admin.products.index')];
    } else {
        $storeNote = 'Semua produk tampil rapi dan siap dipesan.';
        $storeNoteAction = ['label' => 'Kelola kategori', 'url' => route('admin.categories.index')];
    }
@endphp

@section('content')
    <header class="admin-workspace-head">
        <div>
            <p class="admin-eyebrow">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1 class="admin-display">Produk</h1>
        </div>
        <div class="admin-workspace-head__tools">
            <div class="admin-segment" role="group" aria-label="Filter status toko">
                <a href="{{ $filterQuery(null) }}" @class(['admin-segment__btn', 'is-active' => $statusFilter === null])>Semua</a>
                <a href="{{ $filterQuery('tampil') }}" @class(['admin-segment__btn', 'is-active' => $statusFilter === 'tampil'])>Tampil</a>
                <a href="{{ $filterQuery('sembunyi') }}" @class(['admin-segment__btn', 'is-active' => $statusFilter === 'sembunyi'])>Disembunyikan</a>
            </div>
            <a href="{{ route('admin.products.create') }}" class="admin-btn admin-btn--ink">+ Tambah Produk</a>
        </div>
    </header>

    <div class="admin-kpi-grid" aria-label="Ringkasan katalog">
        <article class="admin-stat-card">
            <p class="admin-stat-card__label">Total Produk</p>
            <p class="admin-stat-card__value tabular-nums">{{ $stats['total'] }}</p>
            <p class="admin-stat-card__sub">{{ $stats['featured'] }} tampil di beranda</p>
        </article>
        <article class="admin-stat-card">
            <p class="admin-stat-card__label">Tampil di Toko</p>
            <p class="admin-stat-card__value tabular-nums">{{ $stats['visible'] }}</p>
            <p class="admin-stat-card__sub">{{ $stats['hidden'] }} disembunyikan</p>
        </article>
        <article class="admin-stat-card">
            <p class="admin-stat-card__label">Promo Aktif</p>
            <p class="admin-stat-card__value tabular-nums">{{ $stats['promo'] }}</p>
            <p class="admin-stat-card__sub">Produk dengan harga diskon</p>
        </article>
        <article class="admin-stat-card">
            <p class="admin-stat-card__label">Kategori</p>
            <p class="admin-stat-card__value tabular-nums">{{ $stats['categories'] }}</p>
            <p class="admin-stat-card__sub">Aktif di katalog</p>
        </article>
    </div>

    <div class="admin-products-layout">
        <section class="admin-panel">
            <div class="admin-panel__head">
                <h2 class="admin-panel__title">Daftar Produk</h2>
                <form method="GET" action="{{ route('admin.products.index') }}" class="admin-panel__filters">
                    @if ($statusFilter)
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                    @endif
                    <label class="sr-only" for="q">Cari nama produk</label>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Cari nama produk..." class="admin-input-compact">
                    <label class="sr-only" for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="admin-select-compact" onchange="this.form.submit()">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($filters['kategori'] === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @if ($hasFilters)
                        <a href="{{ $filterQuery($statusFilter) }}" class="admin-quiet-link">Reset</a>
                    @endif
                </form>
            </div>

            <div class="admin-list">
                @forelse ($products as $product)
                    @php
                        $thumb = \App\Http\Controllers\Admin\ProductController::thumbnailUrl($product);
                        $onPromo = $product->discount_price !== null && $product->discount_price > 0;
                    @endphp
                    <div class="admin-list__row">
                        <div class="admin-list__product">
                            <figure class="admin-thumb" aria-hidden="true">
                                @if ($thumb)
                                    <img src="{{ $thumb }}" alt="" width="48" height="48" loading="lazy" decoding="async">
                                @endif
                            </figure>
                            <div>
                                <p class="admin-list__name">{{ $product->name }}</p>
                                <p class="admin-list__meta">
                                    {{ $product->category?->name ?? '—' }}
                                    @if ($product->badge)
                                        · {{ $product->badge }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="admin-list__price tabular-nums">
                            @if ($onPromo)
                                <span class="admin-price-promo">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                <span class="admin-price-was">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="admin-price-promo">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div class="admin-list__status">
                            <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" @class(['admin-status-toggle', $product->is_available ? 'admin-status-toggle--live' : 'admin-status-toggle--hidden'])>
                                    <span class="admin-status-toggle__dot" aria-hidden="true"></span>
                                    {{ $product->is_available ? 'Tampil' : 'Disembunyikan' }}
                                </button>
                            </form>
                        </div>
                        <div class="admin-list__actions">
                            <a href="{{ route('admin.products.edit', $product) }}" class="admin-action-link">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini? Tindakan tidak bisa dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-action-link admin-action-link--danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="admin-empty">Belum ada produk yang cocok dengan filter.</p>
                @endforelse
            </div>
        </section>

        <aside class="admin-rail" aria-label="Ringkasan katalog">
            <section class="admin-panel">
                <h2 class="admin-panel__title">Sebaran Kategori</h2>
                @if ($categoryDistribution->isEmpty())
                    <p class="admin-panel__muted">Belum ada kategori.</p>
                @else
                    <ul class="admin-cat-dist" role="list">
                        @foreach ($categoryDistribution as $category)
                            @php
                                $pct = $categoryTotal > 0
                                    ? round(($category->products_count / $categoryTotal) * 100)
                                    : 0;
                            @endphp
                            <li class="admin-cat-dist__row">
                                <a
                                    href="{{ route('admin.products.index', ['kategori' => $category->id]) }}"
                                    class="admin-cat-dist__link"
                                >
                                    <span class="admin-cat-dist__head">
                                        <span class="admin-cat-dist__name">{{ $category->name }}</span>
                                        <span class="admin-cat-dist__count tabular-nums">{{ $category->products_count }}</span>
                                    </span>
                                    <span class="admin-cat-dist__track" aria-hidden="true">
                                        <span class="admin-cat-dist__fill" style="--dist-pct: {{ $pct }}%"></span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="admin-panel admin-panel--espresso">
                <h2 class="admin-panel__title">Catatan Toko</h2>
                <p class="admin-panel__note">{{ $storeNote }}</p>
                <a href="{{ $storeNoteAction['url'] }}" class="admin-panel__note-link">{{ $storeNoteAction['label'] }}</a>
            </section>
        </aside>
    </div>
@endsection
