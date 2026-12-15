<?php

namespace App\Http\Requests\Api\Customer;

use App\Http\Requests\Api\ApiFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class ParchiVoiceUploadRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'shopkeeper_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('user_type', User::TYPE_SHOPKEEPER)
                    ->where('account_status', User::STATUS_ACTIVE)
                    ->whereNull('deleted_at')),
            ],
            'voice_file' => ['required', 'file', 'mimes:mp3,wav,m4a,aac', 'max:10240'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
