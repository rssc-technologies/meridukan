<?php

namespace App\Http\Requests\Api\Shopkeeper;

use App\Http\Requests\Api\ApiFormRequest;
use Illuminate\Support\Str;
use App\Models\Product;

class ImportProductRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'products' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],

            'products.*.product_name' => [
                'required',
                'string',
                'max:255',
            ],

            'products.*.product_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'products.*.product_stock' => [
                'required',
                'integer',
                'min:0',
            ],

            // Future image support
            'products.*.product_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'products.required' => 'Products are required.',
            'products.array' => 'Products must be an array.',
            'products.min' => 'At least one product is required.',
            'products.max' => 'You can import maximum 100 products at a time.',

            'products.*.product_name.required' =>
                'Product name is required.',

            'products.*.product_price.required' =>
                'Product price is required.',

            'products.*.product_price.numeric' =>
                'Product price must be a number.',

            'products.*.product_stock.required' =>
                'Product stock is required.',

            'products.*.product_stock.integer' =>
                'Product stock must be an integer.',

            'products.*.product_image.image' =>
                'Product image must be a valid image.',

            'products.*.product_image.mimes' =>
                'Product image must be jpg, jpeg, png or webp.',
        ];
    }
}