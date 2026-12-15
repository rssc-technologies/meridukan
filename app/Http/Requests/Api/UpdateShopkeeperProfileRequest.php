<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class UpdateShopkeeperProfileRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'shop_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($this->user()->id),
            ],
            'mobile' => [
                'required',
                Rule::unique('users', 'mobile')->ignore($this->user()->id),
            ],
            'shop_category_id' => ['required', 'exists:shop_categories,id'],
            'business_address' => ['required', 'string'],
            'latitude' => ['nullable'],
            'longitude' => ['nullable'],
            'business_documents' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'fcm_token' => ['nullable', 'string'],
        ];
    }
}