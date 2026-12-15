<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\CustomerRegisterRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\ShopkeeperRegisterRequest;
use App\Http\Requests\Api\UpdateShopkeeperProfileRequest;
use App\Http\Requests\Api\Customer\AccountDeleteRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Google\Cloud\Translate\V2\TranslateClient;
use App\Services\GoogleTranslateService;
class AuthController extends BaseApiController
{
    protected GoogleTranslateService $googleTranslateService;
    public function __construct(GoogleTranslateService $googleTranslateService)
    {
        $this->googleTranslateService = $googleTranslateService;
    }
    public function registerCustomer(CustomerRegisterRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {

            $lang = strtolower($request->header('lang', 'en'));

            $name = trim($request->input('name', ''));
            $address = trim($request->input('address', ''));

            // Prepare bilingual values
            if ($lang === 'hi') {

                $nameHi = !empty($name) ? $this->googleTranslateService->translate($name, 'hi')
                    : '';

                $nameEn = !empty($name) ? $this->googleTranslateService->translate($name, 'en')
                    : '';

                $addressHi = !empty($address)? $this->googleTranslateService->translate($address, 'hi')
                    : '';

                $addressEn = !empty($address) ? $this->googleTranslateService->translate($address, 'en')
                    : '';

            } else {

                $nameHi = !empty($name)
                    ? $this->googleTranslateService->translate($name, 'hi')
                    : '';

                $nameEn = !empty($name)
                    ? $this->googleTranslateService->translate($name, 'en')
                    : '';

                $addressHi = !empty($address)
                    ? $this->googleTranslateService->translate($address, 'hi')
                    : '';

                $addressEn = !empty($address)
                    ? $this->googleTranslateService->translate($address, 'en')
                    : '';
            }

            $user = User::create([

                'role' => User::TYPE_CUSTOMER,
                'role_hi' => $this->googleTranslateService->translate(
                    User::TYPE_CUSTOMER,
                    'hi',
                    'en'
                ),

                'name' => $nameEn,
                'name_hi' => $nameHi,

                'mobile' => $request->string('mobile')->value(),

                'email' => $request->string('email')->value(),

                'address' => $addressEn,
                'address_hi' => $addressHi,

                'password' => $request->string('password')->value(),

                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),

                'fcm_token' => $request->input('fcm_token'),
            ]);

            $token = $user->createToken('customer-api-token')->plainTextToken;

            DB::commit();

            return $this->successResponse(
                $lang === 'hi'
                    ? 'पंजीकरण सफल हुआ।'
                    : 'Registration successful',
                [
                    'user' => $this->mapUser($user),
                    'token' => $token,
                ],
                201
            );

        } catch (Throwable $exception) {

            DB::rollBack();

            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'ग्राहक पंजीकरण विफल रहा। कृपया दर्ज की गई जानकारी जांचकर पुनः प्रयास करें।'
                    : 'Customer registration failed. Please verify submitted data and try again.'
            );
        }
    }
    public function registerShopkeeper(ShopkeeperRegisterRequest $request): JsonResponse
    {
        DB::beginTransaction();

        $documentPath = null;

        try {

            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );

            $documentPath = null;

            if ($request->hasFile('business_documents')) {
                $file = $request->file('business_documents');
            
                $destinationPath = public_path('shopkeeper-documents');
            
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
            
                $fileName = time() . '_' . $file->getClientOriginalName();
            
                $file->move($destinationPath, $fileName);
            
                $documentPath = 'shopkeeper-documents/' . $fileName;
            }

            $shopName = trim($request->input('shop_name', ''));
            $ownerName = trim($request->input('owner_name', ''));
            $businessAddress = trim($request->input('business_address', ''));

            /*
            |--------------------------------------------------------------------------
            | Generate English + Hindi Values
            |--------------------------------------------------------------------------
            | Whatever user enters (Hindi or English), both columns will be filled.
            */
            if ($lang === 'hi') {

                    // Header = hi
                    // English input ko Hindi me convert karo

                    $shopNameEn = $shopName;
                    $shopNameHi = $shopName !== ''
                        ? $this->googleTranslateService->translate($shopName, 'hi', 'en')
                        : '';

                    $ownerNameEn = $ownerName;
                    $ownerNameHi = $ownerName !== ''
                        ? $this->googleTranslateService->translate($ownerName, 'hi', 'en')
                        : '';

                    $businessAddressEn = $businessAddress;
                    $businessAddressHi = $businessAddress !== ''
                        ? $this->googleTranslateService->translate($businessAddress, 'hi', 'en')
                        : '';

                } else {

                    // Header = en

                    $shopNameEn = $shopName;
                    $shopNameHi = $shopName !== ''
                        ? $this->googleTranslateService->translate($shopName, 'hi', 'en')
                        : '';

                    $ownerNameEn = $ownerName;
                    $ownerNameHi = $ownerName !== ''
                        ? $this->googleTranslateService->translate($ownerName, 'hi', 'en')
                        : '';

                    $businessAddressEn = $businessAddress;
                    $businessAddressHi = $businessAddress !== ''
                        ? $this->googleTranslateService->translate($businessAddress, 'hi', 'en')
                        : '';
                }

            $user = User::create([

                'role' => User::TYPE_SHOPKEEPER,

                'role_hi' => $this->googleTranslateService->translate(
                    User::TYPE_SHOPKEEPER,
                    'hi'
                ),

                'name' => $ownerNameEn,
                'name_hi' => $ownerNameHi,

                'shop_name' => $shopNameEn,
                'shop_name_hi' => $shopNameHi,

                'owner_name' => $ownerNameEn,
                'owner_name_hi' => $ownerNameHi,

                'email' => $request->string('email')->value(),

                'mobile' => $request->string('mobile')->value(),

                'shop_category_id' => (int) $request->input('shop_category_id'),

                'business_address' => $businessAddressEn,
                'business_address_hi' => $businessAddressHi,

                'latitude' => $request->input('latitude'),

                'longitude' => $request->input('longitude'),

                'fcm_token' => $request->input('fcm_token'),

                'business_document_path' => $documentPath,

                'password' => $request->string('password')->value(),
            ]);

            $user->load('shopCategory:id,name,name_hi,slug');

            $token = $user->createToken('shopkeeper-api-token')->plainTextToken;

            DB::commit();

            return $this->successResponse(
                $lang === 'hi'
                    ? 'पंजीकरण सफल हुआ।'
                    : 'Registration successful',
                [
                    'user' => $this->mapUser($user),
                    'token' => $token,
                ],
                201
            );

        } catch (Throwable $exception) {

            DB::rollBack();

            if ($documentPath) {
                Storage::disk('public')->delete($documentPath);
            }

            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'दुकानदार पंजीकरण विफल रहा। कृपया दर्ज की गई जानकारी जांचकर पुनः प्रयास करें।'
                    : 'Shopkeeper registration failed. Please verify submitted data and try again.'
            );
        }
    }
 
    // public function updateShopkeeperProfile(UpdateShopkeeperProfileRequest $request): JsonResponse
    // {
    
    //     DB::beginTransaction();
    
    //     try {
    
    //         $user = $request->user();
    
    //         if ($user->role !== 'shopkeeper') {
    //             return $this->errorResponse(
    //                 'Unauthorized access.',
    //                 403
    //             );
    //         }
    
    //         $documentPath = $user->business_document_path;
    
    //         if ($request->hasFile('business_documents')) {
    
    //             if (
    //                 !empty($user->business_document_path) &&
    //                 Storage::disk('public')->exists($user->business_document_path)
    //             ) {
    //                 Storage::disk('public')->delete(
    //                     $user->business_document_path
    //                 );
    //             }
    
    //             $documentPath = $request->file('business_documents')
    //                 ->store('shopkeeper-documents', 'public');
    //         }
    
    //         $user->update([
    //             'shop_name' => $request->shop_name,
    //             'name' => $request->owner_name,
    //             'owner_name' => $request->owner_name,
    //             'email' => $request->email,
    //             'mobile' => $request->mobile,
    //             'shop_category_id' => $request->shop_category_id,
    //             'business_address' => $request->business_address,
    //             'latitude' => $request->latitude,
    //             'longitude' => $request->longitude,
    //             'business_document_path' => $documentPath,
    //             'fcm_token' => $request->fcm_token,
    //         ]);
    
    //         $user->load('shopCategory:id,name,slug');
    
    //         DB::commit();
    
    //         return $this->successResponse(
    //             'Profile updated successfully.',
    //             [
    //                 'user' => $this->mapUser($user)
    //             ]
    //         );
    
    //     } catch (Throwable $exception) {
    
    //         DB::rollBack();
    
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to update profile.'
    //         );
    //     }
    // }
    //  public function login(LoginRequest $request): JsonResponse
    // {
    //     try {
    //         $user = User::query()
    //             ->with('shopCategory:id,name,slug')
    //             ->where('email', $request->string('email')->value())
    //             ->first();

    //         if (! $user || ! Hash::check($request->string('password')->value(), $user->password)) {
    //             return $this->errorResponse('Invalid email or password', 401);
    //         }

    //         if ($user->status === User::STATUS_INACTIVE) {
    //             return $this->errorResponse('Your account is inactive. Please contact support.', 403);
    //         }

    //         $token = $user->createToken($user->role.'-login-token')->plainTextToken;
    //         if($user->role=='customer')
    //         {
    //             $user->update([
    //                 'fcm_token' => $request->fcm_token,
    //                 'latitude'=>$request->latitude ,
    //                 'longitude' => $request->longitude,
    //             ]);
    //         }
    //         else{
    //             $user->update([
    //                 'fcm_token' => $request->fcm_token,
    //             ]);
    //         }
    //         return $this->successResponse('Login successful', [
    //             'user' => $this->mapUser($user),
    //             'token' => $token,
    //         ]);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to login right now. Please try again in a moment.'
    //         );
    //     }
    // }
    public function login(LoginRequest $request): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $user = User::query()
                ->with('shopCategory:id,name,name_hi,slug,slug_hi')
                ->where('email', $request->string('email')->value())
                ->first();
    
            if (! $user || ! Hash::check($request->string('password')->value(), $user->password)) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'अमान्य ईमेल या पासवर्ड।'
                        : 'Invalid email or password',
                    401
                );
            }
    
            if ($user->status === User::STATUS_INACTIVE) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'आपका खाता निष्क्रिय है। कृपया सहायता टीम से संपर्क करें।'
                        : 'Your account is inactive. Please contact support.',
                    403
                );
            }
    
            $token = $user->createToken($user->role . '-login-token')->plainTextToken;
    
            if ($user->role == 'customer') {
    
                $user->update([
                    'fcm_token' => $request->fcm_token,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                ]);
    
            } else {
    
                $user->update([
                    'fcm_token' => $request->fcm_token,
                ]);
            }
    
            $user->refresh();
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'लॉगिन सफल हुआ।'
                    : 'Login successful test',
                [
                    'user' => $this->mapUser($user),
                    'token' => $token,
                ]
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय लॉगिन नहीं किया जा सका। कृपया कुछ देर बाद पुनः प्रयास करें।'
                    : 'Unable to login right now. Please try again in a moment.'
            );
        }
    }
    // public function logout(Request $request): JsonResponse
    // {
    //     try {
    //         $user = $request->user();

    //         if (! $user) {
    //             return $this->errorResponse('Unauthenticated request.', 401);
    //         }

    //         $currentToken = $user->currentAccessToken();

    //         if ($currentToken) {
    //             $currentToken->delete();
    //         } else {
    //             $user->tokens()->delete();
    //         }

    //         return $this->successResponse('Logout successful');
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Logout failed. Please try again with a valid token.'
    //         );
    //     }
    // }
    public function logout(Request $request): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $user = $request->user();
    
            if (! $user) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'अनधिकृत अनुरोध।'
                        : 'Unauthenticated request.',
                    401
                );
            }
    
            $currentToken = $user->currentAccessToken();
    
            if ($currentToken) {
                $currentToken->delete();
            } else {
                $user->tokens()->delete();
            }
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'लॉगआउट सफल हुआ।'
                    : 'Logout successful'
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'लॉगआउट विफल रहा। कृपया वैध टोकन के साथ पुनः प्रयास करें।'
                    : 'Logout failed. Please try again with a valid token.'
            );
        }
    }
    public function deleteRequest(AccountDeleteRequest $request): JsonResponse
    {
        try {
    
            $lang = strtolower( $request->header('lang') ?? $request->header('Accept-Language', 'en') );
    
            $checkuser = User::where('email', $request->email)->first();

            if ($checkuser && Hash::check($request->password, $checkuser->password)) {
                $checkuser->delete_request=1; 
                $checkuser->delete_request_date=date("Y-m-d H:i:s"); 
                $checkuser->save();
                return $this->successResponse(
                    $lang === 'hi' ? 'आपका खाता हटाने के लिए निर्धारित किया गया है।' : 'Your account is scheduled for deletion.'
                );
            } else {
                return $this->errorResponse(
                    $lang === 'hi' ? 'पासवर्ड गलत है।' : 'Password is incorrect'
                );
            }
     
        } catch (Throwable $exception) {
            // echo $exception;
            return $this->exceptionResponse($exception);
        }
    }
    private function mapUser(User $user): array
    {
        return [
            'id' => $user->id,
            'role' => $user->role,
            'account_status' => $user->status,
            'name' => $user->name,
            'owner_name' => $user->owner_name,
            'shop_name' => $user->shop_name,
            'email' => $user->email,
            'mobile' => $user->mobile,
            'address' => $user->address,
            'latitude' => $user->latitude,
            'longitude' => $user->longitude,
            'business_address' => $user->business_address,
            'shop_category_id' => $user->shop_category_id,
            'shop_category' => $user->shopCategory
                ? [
                    'id' => $user->shopCategory->id,
                    'name' => $user->shopCategory->name,
                    'slug' => $user->shopCategory->slug,
                ]
                : null,
            'business_document_url' => $user->business_document_url,
            'created_at' => $user->created_at,
        ];
    }
}
