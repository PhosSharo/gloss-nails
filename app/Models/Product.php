<?php

namespace App\Models;

use App\Models\Concerns\ClearsChatbotCatalogCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use ClearsChatbotCatalogCache;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'images',
        'badge',
        'shopee_url',
        'tiktok_url',
        'is_featured',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'discount_price' => 'integer',
            'images' => 'array',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
