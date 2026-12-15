<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class ShopkeeperRegisterRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [

            'shop_name' => ['required', 'string', 'max:255'],

            'owner_name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'mobile' => [
                'required',
                'string',
                'min:10',
                'max:20',
                'regex:/^[0-9]+$/',
                Rule::unique('users', 'mobile'),
            ],

            'shop_category_id' => [
                'required',
                'integer',
                'exists:shop_categories,id'
            ],

            'fcm_token' => [
                'required',
                'string',
                'max:2000'
            ],

            'latitude' => ['required'],

            'longitude' => ['required'],

            'business_address' => [
                'required',
                'string',
                'max:2000'
            ],

            'business_documents' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120'
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:255'
            ],

            'confirm_password' => [
                'required',
                'same:password'
            ],
        ];
    }

    public function messages(): array
    {
        $lang = strtolower(request()->header('lang', 'en'));

        if ($lang === 'hi') {

            return [

                'shop_name.required' => 'दुकान का नाम आवश्यक है।',

                'owner_name.required' => 'दुकान मालिक का नाम आवश्यक है।',

                'email.required' => 'ईमेल आवश्यक है।',
                'email.email' => 'कृपया सही ईमेल पता दर्ज करें।',
                'email.unique' => 'यह ईमेल पहले से पंजीकृत है।',

                'mobile.required' => 'मोबाइल नंबर आवश्यक है।',
                'mobile.regex' => 'मोबाइल नंबर में केवल अंक होने चाहिए।',
                'mobile.min' => 'मोबाइल नंबर कम से कम 10 अंकों का होना चाहिए।',
                'mobile.max' => 'मोबाइल नंबर 20 अंकों से अधिक नहीं हो सकता।',
                'mobile.unique' => 'यह मोबाइल नंबर पहले से पंजीकृत है।',

                'shop_category_id.required' => 'दुकान श्रेणी आवश्यक है।',
                'shop_category_id.exists' => 'चयनित दुकान श्रेणी मौजूद नहीं है।',

                'fcm_token.required' => 'FCM Token आवश्यक है।',

                'latitude.required' => 'लोकेशन आवश्यक है।',
                'longitude.required' => 'लोकेशन आवश्यक है।',

                'business_address.required' => 'व्यवसाय का पता आवश्यक है।',

                'business_documents.mimes' => 'दस्तावेज़ केवल JPG, JPEG, PNG या PDF होना चाहिए।',
                'business_documents.max' => 'दस्तावेज़ का आकार 5 MB से अधिक नहीं होना चाहिए।',

                'password.required' => 'पासवर्ड आवश्यक है।',
                'password.min' => 'पासवर्ड कम से कम 8 अक्षरों का होना चाहिए।',

                'confirm_password.required' => 'कन्फर्म पासवर्ड आवश्यक है।',
                'confirm_password.same' => 'कन्फर्म पासवर्ड पासवर्ड से मेल नहीं खाता।',
            ];
        }

        return [

            'mobile.regex' => 'Mobile number should contain only digits.',

            'mobile.unique' => 'The mobile has already been taken.',

            'email.unique' => 'The email has already been taken.',

            'confirm_password.same' => 'Confirm password does not match password.',

            'shop_category_id.exists' => 'Selected shop category does not exist.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'mobile' => preg_replace('/\s+/', '', (string) $this->mobile),
        ]);
    }
}