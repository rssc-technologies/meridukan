<?php

namespace App\Http\Requests\Api\Customer;

use App\Http\Requests\Api\ApiFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class ParchiImageUploadRequest extends ApiFormRequest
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
            'parchi_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
