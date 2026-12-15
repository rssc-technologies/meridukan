<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ParchiAttachment extends Model
{
    use HasFactory;

    public const TYPE_IMAGE = 'image';
    public const TYPE_VOICE = 'voice';
    public const TYPE_DOCUMENT = 'document';

    protected $fillable = [
        'parchi_request_id',
        'file_type',
        'file_path',
        'mime_type',
        'file_size',
        'transcription_text',
        'ai_response',
    ];

    protected $appends = [
        'file_url',
    ];

    protected function casts(): array
    {
        return [
            'ai_response' => 'array',
            'file_size' => 'integer',
        ];
    }

    public function parchiRequest(): BelongsTo
    {
        return $this->belongsTo(ParchiRequest::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        return url(Storage::disk('public')->url($this->file_path));
    }
}
