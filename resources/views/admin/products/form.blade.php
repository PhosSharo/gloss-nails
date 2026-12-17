@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@php
    $existingImages = \App\Support\Storefront\StorefrontProductMapper::imageUrls($product->images ?? []);
    $imagePaths = is_array($product->images) ? $product->images : [];
@endphp

@section('content')
    <header class="admin-workspace-head">
        <div>
            <p class="admin-eyebrow">KATALOG STUDIO</p>
            <h1 class="admin-display">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>
        </div>
        <a href="{{ route('admin.products.index') }}" class="admin-quiet-link">← Kembali ke daftar</a>
    </header>

    <form
        method="POST"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
        enctype="multipart/form-data"
        class="admin-form-grid"
        x-data="{
            previews: [],
            addPreviews(event) {
                this.previews.forEach((url) => URL.revokeObjectURL(url));
                this.previews = [];
                for (const file of event.target.files ?? []) {
                    this.previews.push(URL.createObjectURL(file));
                }
            }
        }"
    >
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="admin-form-grid__main">
            <section class="admin-card">
                <h2 class="admin-card__title">Info Utama</h2>
                <div class="admin-field">
                    <label for="name">Nama Produk</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required>
                    @error('name')<p class="admin-field__error">{{ $message }}</p>@enderror
                </div>
                <div class="admin-field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="admin-field__error">{{ $message }}</p>@enderror
                </div>
                <div class="admin-field">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="admin-field">
                    <label for="badge">Label</label>
                    <select id="badge" name="badge">
                        @foreach ($badges as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('badge', $product->badge ?? '') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Harga</h2>
                <div class="admin-form-row">
                    <div class="admin-field">
                        <label for="price">Harga Normal (Rp)</label>
                        <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $product->price) }}" required class="tabular-nums">
                        @error('price')<p class="admin-field__error">{{ $message }}</p>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="discount_price">Harga Promo (opsional)</label>
                        <input id="discount_price" name="discount_price" type="number" min="0" step="1" value="{{ old('discount_price', $product->discount_price) }}" class="tabular-nums">
                    </div>
                </div>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Link Marketplace</h2>
                <div class="admin-field">
                    <label for="shopee_url">Link Shopee</label>
                    <input id="shopee_url" name="shopee_url" type="url" value="{{ old('shopee_url', $product->shopee_url) }}" placeholder="https://">
                </div>
                <div class="admin-field">
                    <label for="tiktok_url">Link TikTok Shop</label>
                    <input id="tiktok_url" name="tiktok_url" type="url" value="{{ old('tiktok_url', $product->tiktok_url) }}" placeholder="https://">
                </div>
            </section>
        </div>

        <aside class="admin-form-grid__side">
            <section class="admin-card">
                <h2 class="admin-card__title">Upload Foto</h2>

                @if ($product->exists && count($imagePaths) > 0)
                    <p class="admin-help">Centang foto yang ingin dipertahankan.</p>
                    <ul class="admin-photo-existing">
                        @foreach ($imagePaths as $index => $path)
                            <li>
                                <label class="admin-photo-existing__item">
                                    <input type="checkbox" name="keep_images[]" value="{{ $path }}" checked>
                                    <img src="{{ $existingImages[$index] ?? '' }}" alt="" loading="lazy" decoding="async">
                                </label>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="admin-field">
                    <label for="photos">Tambah foto (maks. 8, WebP otomatis)</label>
                    <input id="photos" name="photos[]" type="file" accept="image/*" multiple x-on:change="addPreviews($event)">
                </div>

                <ul class="admin-photo-previews" x-show="previews.length" x-cloak>
                    <template x-for="src in previews" :key="src">
                        <li><img :src="src" alt="Pratinjau foto baru"></li>
                    </template>
                </ul>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Status</h2>
                <label class="admin-check">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available ?? true))>
                    <span>Tampil di Toko</span>
                </label>
                <p class="admin-help">Jika nonaktif, produk disembunyikan dari halaman toko.</p>
                <label class="admin-check">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))>
                    <span>Tampil di Beranda</span>
                </label>
                <p class="admin-help">Muncul di rail koleksi halaman depan.</p>

                <button type="submit" class="admin-btn admin-btn--primary w-full">SIMPAN</button>
            </section>
        </aside>
    </form>
@endsection
