<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_FINAL = 'final';

    public const PAYMENT_PENDING = 'pending';
    public const PAYMENT_PAID = 'paid';

    protected $fillable = [
        'invoice_number',
        'shopkeeper_id',
        'billing_month',
        'billing_year',
        'total_orders',
        'free_orders',
        'chargeable_orders',
        'price_per_order',
        'subtotal',
        'tax',
        'discount',
        'grand_total',
        'payment_status',
        'invoice_status',
        'due_date',
        'paid_at',
        'pdf_path',
        'stripe_payment_intent',
        'stripe_payment_id',
        'payment_gateway',
        'payment_response',
    ];
    public function items()
    {
        return $this->hasMany(
            InvoiceItem::class
        );
    }
    public function shopkeeper()
    {
        return $this->belongsTo(
            User::class,
            'shopkeeper_id'
        );
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}