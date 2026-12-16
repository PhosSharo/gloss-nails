<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Support\Filament\Concerns\StoresWebpUploads;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    use StoresWebpUploads;

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Informasi')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                $set('slug', Str::slug($state ?? ''));
                            }),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('badge')
                            ->label('Badge')
                            ->maxLength(255)
                            ->placeholder('Best Seller'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ]),
                Section::make('Harga (IDR)')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('price')
                            ->label('Harga')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp'),
                        TextInput::make('discount_price')
                            ->label('Harga Promo')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp'),
                    ]),
                Section::make('Galeri')
                    ->columnSpanFull()
                    ->schema([
                        self::webpImageUpload('images', 'products')
                            ->label('Foto Produk')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->maxFiles(8)
                            ->columnSpanFull(),
                    ]),
                Section::make('Tautan & Status')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('shopee_url')
                            ->label('URL Shopee')
                            ->url()
                            ->maxLength(2048),
                        TextInput::make('tiktok_url')
                            ->label('URL TikTok Shop')
                            ->url()
                            ->maxLength(2048),
                        Toggle::make('is_available')
                            ->label('Tersedia')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Unggulan')
                            ->default(false),
                    ]),
            ]);
    }
}
