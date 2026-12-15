<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'shop_id',
        'shopkeeper_id',
        'product_category_id',
        'name',
        'product_image',
        'image',
        'product_name',
        'slug',
        'unit',
        'price',
        'product_price',
        'stock_quantity',
        'product_stock',
        'description',
        'is_available',
        'status',
    ];

    protected $appends = [
        'product_image_url',
    ];

    protected function casts(): array
    {
        return [
            'product_price' => 'decimal:2',
            'product_stock' => 'integer',
            'price' => 'decimal:2',
            'stock_quantity' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function shopkeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shopkeeper_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class)->withTrashed();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getProductImageUrlAttribute(): ?string
    {
        $path = $this->image ?: $this->product_image;

        if (! $path) {
            return null;
        }

        return url(Storage::disk('public')->url($path));
    }
}
