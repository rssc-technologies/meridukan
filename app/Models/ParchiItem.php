<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParchiItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'parchi_request_id',
        'product_name',
        'requested_quantity',
        'unit',
        'note',
        'matched_product_id',
    ];

    protected function casts(): array
    {
        return [
            'requested_quantity' => 'decimal:2',
        ];
    }

    public function parchiRequest(): BelongsTo
    {
        return $this->belongsTo(ParchiRequest::class);
    }

    public function matchedProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'matched_product_id')->withTrashed();
    }
}
