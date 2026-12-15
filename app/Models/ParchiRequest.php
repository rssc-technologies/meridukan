<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParchiRequest extends Model
{
    use HasFactory, SoftDeletes;

    public const INPUT_TEXT = 'text';
    public const INPUT_IMAGE = 'image';
    public const INPUT_VOICE = 'voice';
    public const INPUT_MIXED = 'mixed';

    public const STATUS_PENDING = 'pending';
    public const STATUS_QUOTED = 'quoted';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_CONVERTED_TO_ORDER = 'converted_to_order';

    protected $fillable = [
        'request_no',
        'customer_id',
        'shop_id',
        'delivery_address_id',
        'input_type',
        'raw_text',
        'ai_extracted_text',
        'status',
        'customer_note',
        'shopkeeper_note',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id')->withTrashed();
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class)->withTrashed();
    }

    public function deliveryAddress(): BelongsTo
    {
        return $this->belongsTo(CustomerDeliveryAddress::class, 'delivery_address_id')->withTrashed();
    }

    public function items(): HasMany
    {
        return $this->hasMany(ParchiItem::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ParchiAttachment::class);
    }

    public function quotation(): HasOne
    {
        return $this->hasOne(Quotation::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
