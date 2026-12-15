<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shop extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public const VERIFICATION_PENDING = 'pending';
    public const VERIFICATION_APPROVED = 'approved';
    public const VERIFICATION_REJECTED = 'rejected';

    protected $fillable = [
        'shopkeeper_id',
        'shop_category_id',
        'shop_name',
        'owner_name',
        'mobile',
        'email',
        'address',
        'city',
        'pincode',
        'latitude',
        'longitude',
        'opening_time',
        'closing_time',
        'status',
        'verification_status',
        'shop_image',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'deleted_at' => 'datetime',
        ];
    }

    public function scopeNearby(Builder $query, float $latitude, float $longitude, int $radiusKm = 20): Builder
    {
        $haversine = "(6371 * ACOS(COS(RADIANS(?)) * COS(RADIANS(shops.latitude)) * COS(RADIANS(shops.longitude) - RADIANS(?)) + SIN(RADIANS(?)) * SIN(RADIANS(shops.latitude))))";

        return $query
            ->select('shops.*')
            ->selectRaw("{$haversine} as distance_km", [$latitude, $longitude, $latitude])
            ->whereNotNull('shops.latitude')
            ->whereNotNull('shops.longitude')
            ->where('shops.status', self::STATUS_ACTIVE)
            ->where('shops.verification_status', self::VERIFICATION_APPROVED)
            ->having('distance_km', '<=', $radiusKm)
            ->orderBy('distance_km');
    }

    public function scopeFilterByCategory(Builder $query, ?int $shopCategoryId): Builder
    {
        if (! $shopCategoryId) {
            return $query;
        }

        return $query->where('shops.shop_category_id', $shopCategoryId);
    }

    public function scopeSearchName(Builder $query, ?string $search): Builder
    {
        $search = trim((string) $search);

        if ($search === '') {
            return $query;
        }

        return $query->where('shops.shop_name', 'like', '%'.$search.'%');
    }

    public function shopkeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shopkeeper_id')->withTrashed();
    }

    public function shopCategory(): BelongsTo
    {
        return $this->belongsTo(ShopCategory::class, 'shop_category_id')->withTrashed();
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function productCategories(): HasMany
    {
        return $this->hasMany(ProductCategory::class);
    }

    public function parchiRequests(): HasMany
    {
        return $this->hasMany(ParchiRequest::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
