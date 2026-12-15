<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopkeeperMonthlyUsage extends Model
{
    public const PAYMENT_PENDING='pending';

    public const PAYMENT_PAID='paid';
    protected $fillable = [

        'shopkeeper_id',
        'billing_month'	,
        'billing_year',
        'free_orders_limit',
        'total_orders',
        'used_free_orders',
        'chargeable_orders',
        'price_per_order',
        'paid_orders',
        'amount_due',
        'invoice_id',
        'payment_status'	

    ];
    public function shopkeeper()
    {
        return $this->belongsTo(User::class,'shopkeeper_id');
    }
    
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }


}