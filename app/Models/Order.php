<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_PENDING = 'pending';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_PACKED = 'packed';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';

    public const PAYMENT_METHOD_COD = 'cod';
    public const PAYMENT_METHOD_STRIPE = 'stripe';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_ADVANCE_PAID = 'advance_paid';
    public const PAYMENT_PAID = 'paid';
    public const PAYMENT_REFUNDED = 'refunded';

    public const PAYMENT_PENDING = 'pending';
    public const PAYMENT_FAILED = 'failed';

    protected $fillable = [
        'order_no',
        'order_number',
        'order_name',
        'quotation_id',
        'parchi_request_id',
        'customer_id',
        'shop_id',
        'shopkeeper_id',
        'delivery_address_id',
        'subtotal',
        'delivery_charge',
        'advance_amount',
        'remaining_amount',
        'total_amount',
        'payment_method',
        'status',
        'payment_status',
        'stripe_payment_intent_id',
        'placed_at',
        'confirmed_at',
        'delivered_at',
        'cancelled_at',
        'customer_cancellation_reason',
        'shopkeeper_cancellation_reason',
        'estimated_price',
        'available_products',
        'delivery_address',
        'pdf',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'delivery_charge' => 'decimal:2',
            'advance_amount' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'placed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public static function allowedStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_CANCELLED,
            self::STATUS_CONFIRMED,
            self::STATUS_DELIVERED,
        ];
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_CONFIRMED => 'Confirmed',
            self::STATUS_DELIVERED => 'Delivered',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_PACKED => 'Packed',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_SHIPPED => 'Shipped',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_ACTIVE => 'Active',
            default => ucfirst($status),
        };
    }
    public static function statusLabelHi(string $status): string
    {
        return match ($status) {

            'pending' => 'लंबित',

            'confirmed' => 'स्वीकृत',

            'accepted' => 'स्वीकृत',

            'delivered' => 'डिलीवर',

            'cancelled' => 'रद्द',

            'rejected' => 'अस्वीकृत',

            default => ucfirst($status),
        };
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id')->withTrashed();
    }

    public function shopkeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shopkeeper_id')->withTrashed();
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class)->withTrashed();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items(): HasMany
    {
        return $this->orderItems();
    }

    public function deliveryAddress(): BelongsTo
    {
        return $this->belongsTo(DeliveryAddress::class, 'delivery_address_id')->withTrashed();
    }

    public function customerDeliveryAddress(): BelongsTo
    {
        return $this->belongsTo(CustomerDeliveryAddress::class, 'delivery_address_id')->withTrashed();
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class)->withTrashed();
    }

    public function parchiRequest(): BelongsTo
    {
        return $this->belongsTo(ParchiRequest::class)->withTrashed();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
    public function getPdfAttribute($value)
    {
        return $value
            ? asset($value)
            : null;
    }
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
