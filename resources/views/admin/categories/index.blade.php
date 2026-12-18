@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <header class="admin-workspace-head">
        <div>
            <p class="admin-eyebrow">KATALOG STUDIO</p>
            <h1 class="admin-display">Kategori</h1>
        </div>
    </header>

    <section class="admin-panel admin-panel--compact">
        <h2 class="admin-panel__title">Tambah Kategori</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="admin-cat-grid admin-cat-grid--form">
            @csrf
            <div class="admin-field admin-field--flat">
                <label for="new_name">Nama Kategori</label>
                <input id="new_name" name="name" type="text" required placeholder="Contoh: Glamor & Pesta">
            </div>
            <div class="admin-field admin-field--flat">
                <label for="new_sort">Urutan</label>
                <input id="new_sort" name="sort_order" type="number" min="0" max="9999" value="0" class="tabular-nums">
            </div>
            <div aria-hidden="true"></div>
            <div class="admin-cat-grid__actions">
                <button type="submit" class="admin-btn admin-btn--ink">Tambah</button>
            </div>
        </form>
        @error('name')<p class="admin-field__error">{{ $message }}</p>@enderror
    </section>

    <section class="admin-panel admin-panel--flush">
        <div class="admin-cat-grid admin-cat-grid--head" aria-hidden="true">
            <span>Nama</span>
            <span>Urutan</span>
            <span>Produk</span>
            <span class="text-right">Aksi</span>
        </div>

        @forelse ($categories as $category)
            @php($updateFormId = 'cat-update-'.$category->id)
            <div class="admin-cat-grid admin-cat-grid--row">
                <div class="admin-field admin-field--flat">
                    <label class="sr-only" for="name-{{ $category->id }}">Nama</label>
                    <input id="name-{{ $category->id }}" form="{{ $updateFormId }}" type="text" name="name" value="{{ $category->name }}" required>
                </div>
                <div class="admin-field admin-field--flat">
                    <label class="sr-only" for="sort-{{ $category->id }}">Urutan</label>
                    <input id="sort-{{ $category->id }}" form="{{ $updateFormId }}" type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" max="9999" class="tabular-nums">
                </div>
                <p class="admin-cat-grid__count tabular-nums">{{ $category->products_count }}</p>
                <div class="admin-cat-grid__actions">
                    <form id="{{ $updateFormId }}" method="POST" action="{{ route('admin.categories.update', $category) }}" class="inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="admin-action-link">Simpan</button>
                    </form>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="admin-action-link admin-action-link--danger" @disabled($category->products_count > 0)>Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="admin-empty">Belum ada kategori.</p>
        @endforelse
    </section>
@endsection
