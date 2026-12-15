<?php

namespace App\Http\Requests\Api\Shopkeeper;

use App\Http\Requests\Api\ApiFormRequest;
use Illuminate\Support\Str;

class StoreProductRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            //'product_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            //'product_category_id' => ['required', 'integer', 'exists:product_categories,id'],
            //'product_name' => ['required', 'string', 'max:255'],
            
            'product_name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $slug = Str::slug($value);

                    if (\App\Models\Product::where('slug', $slug)->exists()) {
                        $fail('A product with this name already exists.');
                    }
                },
            ],
            'product_price' => ['required', 'numeric', 'min:0'],
            'product_stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_category_id.exists' => 'Selected product category does not exist.',
        ];
    }
}
