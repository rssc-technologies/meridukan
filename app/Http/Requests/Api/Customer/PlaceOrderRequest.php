<?php

namespace App\Http\Requests\Api\Customer;

use App\Http\Requests\Api\ApiFormRequest;
use Illuminate\Validation\Rule;

class PlaceOrderRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'shop_id' => ['required', 'integer', 'exists:users,id'],

            'address' => ['required', 'string', 'max:2000'],

            // 'payment_method' => [
            //     'required',
            //     'string',
            //     Rule::in(['cod', 'stripe'])
            // ],

            'pdf' => [
                'required',
                'file',
                'mimes:pdf',
                'max:10240'
            ],
            // 'estimate_price'=> ['required'],

            'stripe_payment_method_id' => [
                'nullable',
                'required_if:payment_method,stripe',
                'string',
                'max:255'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'shop_id.required' => 'Shop id is required.',
            'shop_id.exists' => 'Selected shop does not exist.',

            'address.required' => 'Address is required.',

            'payment_method.required' => 'Payment method is required.',

            'pdf.mimes' => 'Only PDF files are allowed.',

            'stripe_payment_method_id.required_if' =>
                'Stripe payment method id is required for stripe payment.',
        ];
    }
}