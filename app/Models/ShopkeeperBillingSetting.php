<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopkeeperBillingSetting extends Model
{
    use HasFactory;

    protected $table = 'shopkeeper_billing_settings';

    protected $fillable = [
        'shopkeeper_id',
        'free_orders',
        'price_per_order',
    ];

    protected $casts = [
        'shopkeeper_id' => 'integer',
        'free_orders' => 'integer',
        'price_per_order' => 'decimal:2',
    ];

    public function shopkeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shopkeeper_id');
    }
}