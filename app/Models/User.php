<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public const TYPE_CUSTOMER = 'customer';
    public const TYPE_SHOPKEEPER = 'shopkeeper';
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_SHOPKEEPER = 'shopkeeper';
    public const ROLE_ADMIN = 'admin';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role',
        'status',
        'account_status',
        'rating',
        'name',
        'mobile',
        'mobile',
        'email',
        'address',
        'city',
        'pincode',
        'latitude',
        'longitude',
        'shop_name',
        'owner_name',
        'shop_category_id',
        'business_address',
        'business_document_path',
        'password',
        'fcm_token',
        'role_hi',
        'name_hi',
        'address_hi',
        'city_hi',
        'shop_name_hi',
        'owner_name_hi',
        'business_address_hi',
        'delete_request',
        'delete_request_date'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'business_document_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'deleted_at' => 'datetime',
            'rating' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'password' => 'hashed',
        ];
    }

    public function shopCategory(): BelongsTo
    {
        return $this->belongsTo(ShopCategory::class);
    }

    public function shopkeeperProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'shopkeeper_id');
    }

    public function customerOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function orders(): HasMany
    {
        return $this->customerOrders();
    }

    public function shopkeeperOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'shopkeeper_id');
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class, 'user_id');
    }

    public function customerCart(): HasOne
    {
        return $this->hasOne(Cart::class, 'customer_id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'customer_id');
    }

    public function deliveryAddresses(): HasMany
    {
        return $this->hasMany(DeliveryAddress::class, 'customer_id');
    }

    public function customerDeliveryAddresses(): HasMany
    {
        return $this->hasMany(CustomerDeliveryAddress::class, 'customer_id');
    }

    public function customerParchis(): HasMany
    {
        return $this->hasMany(Parchi::class, 'customer_id');
    }

    public function shopkeeperParchis(): HasMany
    {
        return $this->hasMany(Parchi::class, 'shopkeeper_id');
    }

    public function shopkeeperShops(): HasMany
    {
        return $this->hasMany(Shop::class, 'shopkeeper_id');
    }

    public function shops(): HasMany
    {
        return $this->shopkeeperShops();
    }

    public function customerParchiRequests(): HasMany
    {
        return $this->hasMany(ParchiRequest::class, 'customer_id');
    }

    public function parchiRequests(): HasMany
    {
        return $this->customerParchiRequests();
    }

    public function customerQuotations(): HasMany
    {
        return $this->hasMany(Quotation::class, 'customer_id');
    }

    public function customerPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'customer_id');
    }

    public function customerShopConnections(): HasMany
    {
        return $this->hasMany(CustomerShopConnection::class, 'customer_id');
    }

    public function getBusinessDocumentUrlAttribute(): ?string
    {
        if (! $this->business_document_path) {
            return null;
        }
    
        return asset($this->business_document_path);
    }
    public function billing()
    {
        return $this->hasOne(ShopkeeperBillingSetting::class, 'shopkeeper_id');
    }
    
    public function usage()
    {
        return $this->hasOne(ShopkeeperUsage::class, 'shopkeeper_id');
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'shopkeeper_id');
    }
}
