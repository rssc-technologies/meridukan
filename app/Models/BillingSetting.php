<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingSetting extends Model
{
    protected $fillable = [

        'free_orders_per_month',

        'price_per_extra_order',

        'effective_from',

    ];
}