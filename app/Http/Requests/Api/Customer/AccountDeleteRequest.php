<?php

namespace App\Http\Requests\Api\Customer;

use App\Http\Requests\Api\ApiFormRequest;
use Illuminate\Validation\Rule;

class AccountDeleteRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],

            'password' => ['required'],

            
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email id is required.',
            'email.exists' => 'Given email does not exist.',

            'password.required' => 'Password is required.', 
        ];
    }
}