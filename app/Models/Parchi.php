<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Parchi extends Model
{
    use HasFactory;

    public const TYPE_IMAGE = 'image';
    public const TYPE_VOICE = 'voice';

    protected $fillable = [
        'customer_id',
        'shopkeeper_id',
        'type',
        'file_path',
        'note',
        'status',
    ];

    protected $appends = [
        'file_url',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function shopkeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shopkeeper_id');
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        return url(Storage::disk('public')->url($this->file_path));
    }
}
