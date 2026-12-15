<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Google\Cloud\Translate\V2\TranslateClient;
use App\Services\GoogleTranslateService;
use Illuminate\Support\Facades\DB;
class ProfileController extends Controller
{
    protected GoogleTranslateService $googleTranslateService;

    public function __construct(GoogleTranslateService $googleTranslateService)
    {
        $this->googleTranslateService = $googleTranslateService;
    }
    public function viewProfile(Request $request): JsonResponse
    {
        try {
    
            $user = $request->user();
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $response = [
    
                'id' => $user->id,
    
                'role' => $lang === 'hi'
                    ? ($user->role_hi ?: $user->role)
                    : $user->role,
    
                'email' => $user->email,
    
                'mobile' => $user->mobile,
    
                'latitude' => $user->latitude,
    
                'longitude' => $user->longitude, 
                'profile_img'=>$user->profile_img ? asset($user->profile_img) : null,
    
                'address' => $lang === 'hi'
                    ? ($user->address_hi ?: $user->address)
                    : $user->address,
            ];
    
            /*
            |--------------------------------------------------------------------------
            | Customer Profile
            |--------------------------------------------------------------------------
            */
    
            if ($user->role === User::TYPE_CUSTOMER) {
    
                $response['name'] = $lang === 'hi'
                    ? ($user->name_hi ?: $user->name)
                    : $user->name;
            }
    
            /*
            |--------------------------------------------------------------------------
            | Shopkeeper Profile
            |--------------------------------------------------------------------------
            */
    
            if ($user->role === User::TYPE_SHOPKEEPER) {
    
                $response['shop_img'] = $user->shop_img ? url('storage/' . $user->shop_img)
    : null;
    
                $response['shop_name'] = $lang === 'hi'
                    ? ($user->shop_name_hi ?: $user->shop_name)
                    : $user->shop_name;
    
                $response['owner_name'] = $lang === 'hi'
                    ? ($user->owner_name_hi ?: $user->owner_name)
                    : $user->owner_name;
    
                $response['shop_category_id'] = $user->shop_category_id;
    
                $response['shop_category'] = $user->shopCategory
                    ? ($lang === 'hi'
                        ? ($user->shopCategory->name_hi ?: $user->shopCategory->name)
                        : $user->shopCategory->name)
                    : null;
    
                $response['business_address'] = $lang === 'hi'
                    ? ($user->business_address_hi ?: $user->business_address)
                    : $user->business_address;
    
               $response['business_document_path'] =$user->business_document_path ? asset($user->business_document_path) : null;
            }
    
            return response()->json([
                'status' => true,
                'message' => $lang === 'hi'
                    ? 'प्रोफ़ाइल सफलतापूर्वक प्राप्त हुई।'
                    : 'Profile fetched successfully',
                'data' => $response,
            ]);
    
        } catch (Throwable $exception) {
    
            return response()->json([
                'status' => false,
                'message' => $lang === 'hi'
                    ? 'प्रोफ़ाइल प्राप्त नहीं की जा सकी। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch profile. Please try again.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    /**
     * Update Profile
     */
    // public function updateProfile(Request $request): JsonResponse
    // {
    //     try {

    //         $user = $request->user();

    //         if ($user->role === 'customer') {

    //             $validator = Validator::make($request->all(), [
    //                 'name' => 'required|string|max:255',
    //                 'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    //                 'mobile' => 'required|string|max:20|unique:users,mobile,' . $user->id,
    //                 'latitude' => 'required',
    //                 'longitude' => 'required',
    //             ]);

    //         } elseif ($user->role === 'shopkeeper') {

    //             $validator = Validator::make($request->all(), [
    //                 'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    //                 'mobile' => 'required|string|max:20|unique:users,mobile,' . $user->id,
    //                 'latitude' => 'required',
    //                 'longitude' => 'required',

    //                 'shop_name' => 'required|string|max:255',
    //                 'owner_name' => 'required|string|max:255',
    //                 'shop_category_id' => 'required|exists:shop_categories,id',
    //                 'business_address' => 'required|string',

    //                 'shop_img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

    //                 'business_document_path' =>
    //                     'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
    //             ]);

    //         } else {

    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Invalid user role.'
    //             ], 422);
    //         }

    //         if ($validator->fails()) {

    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation Error',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         /**
    //          * Common Fields
    //          */
    //         $user->email = $request->email;
    //         $user->mobile = $request->mobile;
    //         $user->latitude = $request->latitude;
    //         $user->longitude = $request->longitude;

    //         /**
    //          * Customer Update
    //          */
    //         if ($user->role === 'customer') {

    //             $user->name = $request->name;
    //         }

    //         /**
    //          * Shopkeeper Update
    //          */
    //         if ($user->role === 'shopkeeper') {

    //             $user->shop_name = $request->shop_name;
    //             $user->owner_name = $request->owner_name;
    //             $user->shop_category_id = $request->shop_category_id;
    //             $user->business_address = $request->business_address;

    //             if ($request->hasFile('shop_img')) {

    //                 $shopImage = $request
    //                     ->file('shop_img')
    //                     ->store('shop-images', 'public');

    //                 $user->shop_img = $shopImage;
    //             }

    //             if ($request->hasFile('business_document_path')) {

    //                 $document = $request
    //                     ->file('business_document_path')
    //                     ->store('business-documents', 'public');

    //                 $user->business_document_path = $document;
    //             }
    //         }

    //         $user->save();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Profile updated successfully',
    //             'data' => $user->fresh()
    //         ]);

    //     } catch (\Exception $e) {

    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage(),
    //             'line' => $e->getLine(),
    //             'file' => $e->getFile(),
    //         ], 500);
    //     }
    // }
    public function updateProfile(Request $request): JsonResponse
    {
        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );
        
        $messages = $lang === 'hi'
            ? [
                'required' => ':attribute आवश्यक है।',
                'email' => ':attribute मान्य ईमेल होना चाहिए।',
                'unique' => ':attribute पहले से मौजूद है।',
                'exists' => 'चयनित :attribute उपलब्ध नहीं है।',
                'image' => ':attribute एक वैध इमेज होनी चाहिए।',
                'mimes' => ':attribute का प्रकार मान्य नहीं है।',
                'max' => ':attribute बहुत बड़ा है।',
            ]
            : [];
        
        $attributes = $lang === 'hi'
            ? [
                'name' => 'नाम',
                'email' => 'ईमेल',
                'mobile' => 'मोबाइल नंबर',
                'latitude' => 'अक्षांश',
                'longitude' => 'देशांतर',
                'address' => 'पता',
                'shop_name' => 'दुकान का नाम',
                'owner_name' => 'मालिक का नाम',
                'shop_category_id' => 'दुकान की श्रेणी',
                'business_address' => 'व्यावसायिक पता',
                'shop_img' => 'दुकान की फोटो',
                'business_document_path' => 'व्यावसायिक दस्तावेज़',
            ]
            : [];
        try {
    
            $user = $request->user();
           
            if ($user->role === 'customer') {
    
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255|unique:users,email,' . $user->id,
                    'mobile' => 'required|string|max:20|unique:users,mobile,' . $user->id,
                    'latitude' => 'nullable',
                    'longitude' => 'nullable',
                    'address' => 'nullable|string|max:2000',
                    'profile_img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                ],
                $messages,
                $attributes
                );
    
            } elseif ($user->role === 'shopkeeper') {
    
                $validator = Validator::make($request->all(), [
                    'email' => 'required|email|max:255|unique:users,email,' . $user->id,
                    'mobile' => 'required|string|max:20|unique:users,mobile,' . $user->id,
                    'latitude' => 'required',
                    'longitude' => 'required',
    
                    'shop_name' => 'required|string|max:255',
                    'owner_name' => 'required|string|max:255',
                    'shop_category_id' => 'required|exists:shop_categories,id',
                    'business_address' => 'required|string',
    
                    'shop_img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
    
                    'business_document_path' =>
                        'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
                ],
                $messages,
                $attributes);
    
            } else {
    
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid user role.'
                ], 422);
            }
    
            if ($validator->fails()) {
    
                return response()->json([
                    'success' => false,
                    'message' => $lang === 'hi'
                        ? 'वैलिडेशन त्रुटि'
                        : 'Validation Error',
                    'errors' => $validator->errors()
                ], 422);
            }
    
            /*
            |--------------------------------------------------------------------------
            | Common Fields
            |--------------------------------------------------------------------------
            */
    
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->latitude = $request->latitude;
            $user->longitude = $request->longitude;
    
            /*
            |--------------------------------------------------------------------------
            | Customer
            |--------------------------------------------------------------------------
            */
    
            if ($user->role === 'customer') {
    
                $name = trim($request->name);
                $address = trim($request->address ?? '');
                
               if ($request->hasFile('profile_img')) {

                    $image = $request->file('profile_img');
                
                    $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                
                    // public/profile_img में save करें
                    $image->move(public_path('profile_img'), $fileName);
                
                    // Database में path save करें
                    $user->profile_img = 'profile_img/' . $fileName;
                }
    
                if ($lang === 'hi') {
    
                    $user->name_hi = $this->googleTranslateService->translate(
                        $name,
                        'hi',
                        'en'
                    );
                    $user->name = $this->googleTranslateService->translate(
                        $user->name_hi,
                        'en',
                        'hi'
                    );
    
                    if ($address !== '') {
    
                        $user->address_hi = $this->googleTranslateService->translate($address, 'hi');
    
                        $user->address = $this->googleTranslateService->translate(
                            $user->address_hi,
                            'en',
                            'hi'
                        );
                    }
    
                } else {
    
                    $user->name = $this->googleTranslateService->translate($name, 'en');
    
                    $user->name_hi = $this->googleTranslateService->translate(
                        $user->name,
                        'hi',
                        'en'
                    );
    
                    if ($address !== '') {
    
                        $user->address = $this->googleTranslateService->translate($address, 'en');
    
                        $user->address_hi = $this->googleTranslateService->translate(
                            $user->address,
                            'hi',
                            'en'
                        );
                    }
                }
            }
    
            /*
            |--------------------------------------------------------------------------
            | Shopkeeper
            |--------------------------------------------------------------------------
            */
    
            if ($user->role === 'shopkeeper') {
    
                $shopName = trim($request->shop_name);
                $ownerName = trim($request->owner_name);
                $businessAddress = trim($request->business_address);
    
                if ($lang === 'hi') {
    
                    $user->shop_name_hi = $this->googleTranslateService->translate($shopName, 'hi');
                    $user->shop_name = $this->googleTranslateService->translate(
                        $user->shop_name_hi,
                        'en',
                        'hi'
                    );
    
                    $user->owner_name_hi = $this->googleTranslateService->translate($ownerName, 'hi');
                    $user->owner_name = $this->googleTranslateService->translate(
                        $user->owner_name_hi,
                        'en',
                        'hi'
                    );
    
                    $user->business_address_hi = $this->googleTranslateService->translate($businessAddress, 'hi');
                    $user->business_address = $this->googleTranslateService->translate(
                        $user->business_address_hi,
                        'en',
                        'hi'
                    );
    
                } else {
    
                    $user->shop_name = $this->googleTranslateService->translate($shopName, 'en');
                    $user->shop_name_hi = $this->googleTranslateService->translate(
                        $user->shop_name,
                        'hi',
                        'en'
                    );
    
                    $user->owner_name = $this->googleTranslateService->translate($ownerName, 'en');
                    $user->owner_name_hi = $this->googleTranslateService->translate(
                        $user->owner_name,
                        'hi',
                        'en'
                    );
    
                    $user->business_address = $this->googleTranslateService->translate($businessAddress, 'en');
                    $user->business_address_hi = $this->googleTranslateService->translate(
                        $user->business_address,
                        'hi',
                        'en'
                    );
                }
    
                $user->shop_category_id = $request->shop_category_id;
    
                if ($request->hasFile('shop_img')) {
    
                    $shopImage = $request
                        ->file('shop_img')
                        ->store('shop-images', 'public');
    
                    $user->shop_img = $shopImage;
                }
    
                if ($request->hasFile('business_document_path')) {
    
                    $document = $request
                        ->file('business_document_path')
                        ->store('business-documents', 'public');
    
                    $user->business_document_path = $document;
                }
            }
    
            $user->save();
    
            $user = $user->fresh()->load('shopCategory');
    
            return response()->json([
    
                'success' => true,
    
                'message' => $lang === 'hi'
                    ? 'प्रोफ़ाइल सफलतापूर्वक अपडेट की गई।'
                    : 'Profile updated successfully',
    
                'data' => [
    
                    'id' => $user->id,
    
                    'role' => $lang === 'hi'
                        ? ($user->role_hi ?: $user->role)
                        : $user->role,
    
                    'email' => $user->email,
                    'mobile' => $user->mobile,
                    'latitude' => $user->latitude,
                    'longitude' => $user->longitude,
    
                    'name' => $user->role === 'customer'
                        ? ($lang === 'hi'
                            ? ($user->name_hi ?: $user->name)
                            : $user->name)
                        : null,
    
                    'shop_name' => $user->role === 'shopkeeper'
                        ? ($lang === 'hi'
                            ? ($user->shop_name_hi ?: $user->shop_name)
                            : $user->shop_name)
                        : null,
    
                    'owner_name' => $user->role === 'shopkeeper'
                        ? ($lang === 'hi'
                            ? ($user->owner_name_hi ?: $user->owner_name)
                            : $user->owner_name)
                        : null,
    
                    'shop_category' => $user->role === 'shopkeeper'
                        ? ($lang === 'hi'
                            ? ($user->shopCategory->name_hi ?? $user->shopCategory->name)
                            : ($user->shopCategory->name ?? null))
                        : null,
    
                    'address' => $lang === 'hi'
                        ? ($user->address_hi ?: $user->address)
                        : $user->address,
    
                    'business_address' => $user->role === 'shopkeeper'
                        ? ($lang === 'hi'
                            ? ($user->business_address_hi ?: $user->business_address)
                            : $user->business_address)
                        : null,
    
                    'shop_img' => $user->shop_img
                        ? asset('storage/' . $user->shop_img)
                        : null,
    
                    'business_document_path' => $user->business_document_path
                        ? asset('storage/' . $user->business_document_path)
                        : null,
                ]
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
        
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }
}