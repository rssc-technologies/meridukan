<?php

namespace App\Http\Requests\Api\Shopkeeper;

use App\Http\Requests\Api\ApiFormRequest;

class SearchOrderRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'keyword' => ['required', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        $lang = strtolower(request()->header('lang', 'en'));

        if ($lang === 'hi') {

            return [

                'keyword.required' => 'खोज शब्द आवश्यक है।',
                'keyword.string' => 'खोज शब्द मान्य होना चाहिए।',
                'keyword.max' => 'खोज शब्द 255 अक्षरों से अधिक नहीं हो सकता।',

                'per_page.integer' => 'Per Page एक संख्या होनी चाहिए।',
                'per_page.min' => 'Per Page कम से कम 1 होना चाहिए।',
                'per_page.max' => 'Per Page 100 से अधिक नहीं हो सकता।',
            ];
        }

        return [

            'keyword.required' => 'Keyword is required.',
            'keyword.string' => 'Keyword must be a valid string.',
            'keyword.max' => 'Keyword may not be greater than 255 characters.',

            'per_page.integer' => 'Per page must be a number.',
            'per_page.min' => 'Per page must be at least 1.',
            'per_page.max' => 'Per page may not be greater than 100.',
        ];
    }
}