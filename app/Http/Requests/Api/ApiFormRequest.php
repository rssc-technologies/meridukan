<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class ApiFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        $lang = strtolower($this->header('lang', 'en'));

        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'message' => $lang === 'hi'
                    ? 'सत्यापन विफल रहा।'
                    : 'Validation failed',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    protected function failedAuthorization(): void
    {
        $lang = strtolower($this->header('lang', 'en'));

        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'message' => $lang === 'hi'
                    ? 'आप इस कार्य को करने के लिए अधिकृत नहीं हैं।'
                    : 'You are not authorized to perform this action.',
            ], 403)
        );
    }
}