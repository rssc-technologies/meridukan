<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerConnectedShop extends Model
{
    protected $table = 'customer_connected_shops';

    protected $fillable = [
        'customer_id',
        'shopkeeper_id',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function shopkeeper()
    {
        return $this->belongsTo(User::class, 'shopkeeper_id');
    }
}