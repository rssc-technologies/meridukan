<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class CustomerRegisterRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'mobile' => [
                'required',
                'string',
                'min:10',
                'max:20',
                'regex:/^[0-9]+$/',
                Rule::unique('users', 'mobile'),
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'latitude' => ['required'],
            'longitude' => ['required'],

            'fcm_token' => ['required', 'string', 'max:2000'],

            'address' => ['nullable', 'string', 'max:2000'],

            'password' => ['required', 'string', 'min:8', 'max:255'],

            'confirm_password' => ['required', 'same:password'],
        ];
    }

    public function messages(): array
    {
        $lang = strtolower(request()->header('lang', 'en'));

        if ($lang === 'hi') {

            return [

                'name.required' => 'नाम आवश्यक है।',

                'mobile.required' => 'मोबाइल नंबर आवश्यक है।',
                'mobile.unique' => 'यह मोबाइल नंबर पहले से पंजीकृत है।',
                'mobile.regex' => 'मोबाइल नंबर में केवल अंक होने चाहिए।',
                'mobile.min' => 'मोबाइल नंबर कम से कम 10 अंकों का होना चाहिए।',
                'mobile.max' => 'मोबाइल नंबर 20 अंकों से अधिक नहीं हो सकता।',

                'email.required' => 'ईमेल आवश्यक है।',
                'email.email' => 'कृपया सही ईमेल पता दर्ज करें।',
                'email.unique' => 'यह ईमेल पहले से पंजीकृत है।',

                'latitude.required' => 'लोकेशन आवश्यक है।',
                'longitude.required' => 'लोकेशन आवश्यक है।',

                'fcm_token.required' => 'FCM Token आवश्यक है।',

                'password.required' => 'पासवर्ड आवश्यक है।',
                'password.min' => 'पासवर्ड कम से कम 8 अक्षरों का होना चाहिए।',

                'confirm_password.required' => 'पासवर्ड की पुष्टि आवश्यक है।',
                'confirm_password.same' => 'कन्फर्म पासवर्ड पासवर्ड से मेल नहीं खाता।',
            ];
        }

        return [

            'mobile.regex' => 'Mobile number should contain only digits.',
            'mobile.unique' => 'The mobile has already been taken.',

            'email.unique' => 'The email has already been taken.',

            'confirm_password.same' => 'Confirm password does not match password.',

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