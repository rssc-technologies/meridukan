<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\Customer\StoreDeliveryAddressRequest;
use App\Http\Resources\CustomerDeliveryAddressResource;
use App\Models\DeliveryAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Google\Cloud\Translate\V2\TranslateClient;
use App\Services\GoogleTranslateService;
class CustomerDeliveryAddressController extends BaseApiController
{
    protected GoogleTranslateService $googleTranslateService;
    public function __construct(GoogleTranslateService $googleTranslateService)
    {
        $this->googleTranslateService = $googleTranslateService;
    }
    public function index(Request $request): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $addresses = DeliveryAddress::query()
                ->where('customer_id', (int) $request->user()->id)
                ->orderByDesc('is_default')
                ->latest('id')
                ->get()
                ->map(function ($address) use ($lang) {
    
                    return [
                        'id' => $address->id,
                        'customer_id' => $address->customer_id,
    
                        'name' => $lang === 'hi'
                            ? ($address->name_hi ?: $address->name)
                            : $address->name,
    
                        'mobile' => $address->mobile,
    
                        'address_line_1' => $lang === 'hi'
                            ? ($address->address_line_1_hi ?: $address->address_line_1)
                            : $address->address_line_1,
    
                        'address_line_2' => $lang === 'hi'
                            ? ($address->address_line_2_hi ?: $address->address_line_2)
                            : $address->address_line_2,
    
                        'city' => $lang === 'hi'
                            ? ($address->city_hi ?: $address->city)
                            : $address->city,
    
                        'state' => $lang === 'hi'
                            ? ($address->state_hi ?: $address->state)
                            : $address->state,
    
                        'pincode' => $address->pincode,
    
                        'latitude' => $address->latitude,
                        'longitude' => $address->longitude,
    
                        'landmark' => $lang === 'hi'
                            ? ($address->landmark_hi ?: $address->landmark)
                            : $address->landmark,
    
                        'address_type' => $address->address_type,
    
                        'is_default' => (bool) $address->is_default,
    
                        'created_at' => $address->created_at,
                        'updated_at' => $address->updated_at,
                    ];
                });
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'पते सफलतापूर्वक प्राप्त हुए।'
                    : 'Data fetched successfully',
                [
                    'delivery_addresses' => $addresses,
                ]
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'डिलीवरी पते प्राप्त नहीं किए जा सके। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch delivery addresses right now. Please try again.'
            );
        }
    }

    // public function store(StoreDeliveryAddressRequest $request): JsonResponse
    // {
    //     DB::beginTransaction();

    //     try {
    //         $customerId = (int) $request->user()->id;
    //         $isDefault = (bool) $request->boolean('is_default', false);
    //         $hasAnyAddress = DeliveryAddress::query()->where('customer_id', $customerId)->exists();

    //         if ($isDefault || ! $hasAnyAddress) {
    //             DeliveryAddress::query()
    //                 ->where('customer_id', $customerId)
    //                 ->update(['is_default' => false]);
    //         }

    //         $address = DeliveryAddress::create([
    //             'customer_id' => $customerId,
    //             'name' => $request->string('name')->value(),
    //             'mobile' => $request->string('mobile')->value(),
    //             'address_line_1' => $request->string('address_line_1')->value(),
    //             'address_line_2' => $request->input('address_line_2'),
    //             'city' => $request->string('city')->value(),
    //             'state' => $request->string('state')->value(),
    //             'pincode' => $request->string('pincode')->value(),
    //             'landmark' => $request->input('landmark'),
    //             'is_default' => $isDefault || ! $hasAnyAddress,
    //         ]);

    //         DB::commit();

    //         return $this->successResponse('Delivery address added successfully', [
    //             'delivery_address' => (new CustomerDeliveryAddressResource($address))->resolve(),
    //         ], 201);
    //     } catch (Throwable $exception) {
    //         DB::rollBack();

    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to add delivery address right now. Please try again.'
    //         );
    //     }
    // }
    public function store(StoreDeliveryAddressRequest $request): JsonResponse
    {
        DB::beginTransaction();
    
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $customerId = (int) $request->user()->id;
            $address_type=trim($request->input('address_type', ''));
            $isDefault = (bool) $request->boolean('is_default', false);
    
            $hasAnyAddress = DeliveryAddress::query()
                ->where('customer_id', $customerId)
                ->exists();
    
            if ($isDefault || ! $hasAnyAddress) {
    
                DeliveryAddress::query()
                    ->where('customer_id', $customerId)
                    ->update([
                        'is_default' => false
                    ]);
            }
    
            /*
            |--------------------------------------------------------------------------
            | Original Values
            |--------------------------------------------------------------------------
            */
    
            $name = trim($request->input('name', ''));
            $address1 = trim($request->input('address_line_1', ''));
            $address2 = trim($request->input('address_line_2', ''));
            $city = trim($request->input('city', ''));
            $state = trim($request->input('state', ''));
            $landmark = trim($request->input('landmark', ''));
    
            /*
            |--------------------------------------------------------------------------
            | Generate English + Hindi
            |--------------------------------------------------------------------------
            */
    
            if ($lang === 'hi') {
    
                $nameHi = $this->googleTranslateService->translate($name, 'hi');
                $nameEn = $this->googleTranslateService->translate($nameHi, 'en', 'hi');
    
                $address1Hi = $this->googleTranslateService->translate($address1, 'hi');
                $address1En = $this->googleTranslateService->translate($address1Hi, 'en', 'hi');
    
                $address2Hi = $address2 !== ''
                    ? $this->googleTranslateService->translate($address2, 'hi')
                    : null;
    
                $address2En = $address2Hi
                    ? $this->googleTranslateService->translate($address2Hi, 'en', 'hi')
                    : null;
    
                $cityHi = $this->googleTranslateService->translate($city, 'hi');
                $cityEn = $this->googleTranslateService->translate($cityHi, 'en', 'hi');
    
                $stateHi = $this->googleTranslateService->translate($state, 'hi');
                $stateEn = $this->googleTranslateService->translate($stateHi, 'en', 'hi');
    
                $landmarkHi = $landmark !== ''
                    ? $this->googleTranslateService->translate($landmark, 'hi')
                    : null;
    
                $landmarkEn = $landmarkHi
                    ? $this->googleTranslateService->translate($landmarkHi, 'en', 'hi')
                    : null;
    
            } else {
    
                $nameEn = $this->googleTranslateService->translate($name, 'en');
                $nameHi = $this->googleTranslateService->translate($nameEn, 'hi', 'en');
    
                $address1En = $this->googleTranslateService->translate($address1, 'en');
                $address1Hi = $this->googleTranslateService->translate($address1En, 'hi', 'en');
    
                $address2En = $address2 !== ''
                    ? $this->googleTranslateService->translate($address2, 'en')
                    : null;
    
                $address2Hi = $address2En
                    ? $this->googleTranslateService->translate($address2En, 'hi', 'en')
                    : null;
    
                $cityEn = $this->googleTranslateService->translate($city, 'en');
                $cityHi = $this->googleTranslateService->translate($cityEn, 'hi', 'en');
    
                $stateEn = $this->googleTranslateService->translate($state, 'en');
                $stateHi = $this->googleTranslateService->translate($stateEn, 'hi', 'en');
    
                $landmarkEn = $landmark !== ''
                    ? $this->googleTranslateService->translate($landmark, 'en')
                    : null;
    
                $landmarkHi = $landmarkEn
                    ? $this->googleTranslateService->translate($landmarkEn, 'hi', 'en')
                    : null;
            }
    
            $address = DeliveryAddress::create([
    
                'customer_id' => $customerId,
    
                'name' => $nameEn,
                'name_hi' => $nameHi,
    
                'mobile' => $request->string('mobile')->value(),
    
                'address_line_1' => $address1En,
                'address_line_1_hi' => $address1Hi,
    
                'address_line_2' => $address2En,
                'address_line_2_hi' => $address2Hi,
    
                'city' => $cityEn,
                'city_hi' => $cityHi,
    
                'state' => $stateEn,
                'state_hi' => $stateHi,
    
                'pincode' => $request->string('pincode')->value(),
    
                'landmark' => $landmarkEn,
                'landmark_hi' => $landmarkHi,
    
                'is_default' => $isDefault || ! $hasAnyAddress,
                'address_type'=>$address_type,
            ]);
    
            DB::commit();
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'डिलीवरी पता सफलतापूर्वक जोड़ दिया गया।'
                    : 'Delivery address added successfully',
                [
                    'delivery_address' => (new CustomerDeliveryAddressResource($address))->resolve(),
                ],
                201
            );
    
        } catch (Throwable $exception) {
    
            DB::rollBack();
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'अभी डिलीवरी पता जोड़ने में असमर्थ। कृपया पुनः प्रयास करें।'
                    : 'Unable to add delivery address right now. Please try again.'
            );
        }
    }

    // public function setDefault(Request $request, int $id): JsonResponse
    // {
    //     DB::beginTransaction();

    //     try {
    //         $customerId = (int) $request->user()->id;
    //         $address = DeliveryAddress::query()
    //             ->where('customer_id', $customerId)
    //             ->where('id', $id)
    //             ->first();

    //         if (! $address) {
    //             DB::rollBack();

    //             return $this->errorResponse('Delivery address not found or unauthorized', 404);
    //         }

    //         DeliveryAddress::query()
    //             ->where('customer_id', $customerId)
    //             ->update(['is_default' => false]);

    //         $address->is_default = true;
    //         $address->save();

    //         DB::commit();

    //         return $this->successResponse('Default delivery address updated successfully', [
    //             'delivery_address' => (new CustomerDeliveryAddressResource($address))->resolve(),
    //         ]);
    //     } catch (Throwable $exception) {
    //         DB::rollBack();

    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to set default delivery address right now. Please try again.'
    //         );
    //     }
    // }
    public function setDefault(Request $request, int $id): JsonResponse
    {
        DB::beginTransaction();
    
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $customerId = (int) $request->user()->id;
    
            $address = DeliveryAddress::query()
                ->where('customer_id', $customerId)
                ->where('id', $id)
                ->first();
    
            if (! $address) {
    
                DB::rollBack();
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'डिलीवरी पता नहीं मिला या आपको इसकी अनुमति नहीं है।'
                        : 'Delivery address not found or unauthorized',
                    404
                );
            }
    
            DeliveryAddress::query()
                ->where('customer_id', $customerId)
                ->update([
                    'is_default' => false,
                ]);
    
            $address->is_default = true;
            $address->save();
    
            DB::commit();
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'डिफ़ॉल्ट डिलीवरी पता सफलतापूर्वक अपडेट किया गया।'
                    : 'Default delivery address updated successfully',
                [
                    'delivery_address' => (new CustomerDeliveryAddressResource($address))->resolve(),
                ]
            );
    
        } catch (Throwable $exception) {
    
            DB::rollBack();
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'अभी डिफ़ॉल्ट डिलीवरी पता सेट नहीं किया जा सका। कृपया पुनः प्रयास करें।'
                    : 'Unable to set default delivery address right now. Please try again.'
            );
        }
    }

    // public function destroy(Request $request, int $id): JsonResponse
    // {
    //     DB::beginTransaction();

    //     try {
    //         $customerId = (int) $request->user()->id;
    //         $address = DeliveryAddress::query()
    //             ->where('customer_id', $customerId)
    //             ->where('id', $id)
    //             ->first();

    //         if (! $address) {
    //             DB::rollBack();

    //             return $this->errorResponse('Delivery address not found or unauthorized', 404);
    //         }

    //         $wasDefault = (bool) $address->is_default;
    //         $address->delete();

    //         if ($wasDefault) {
    //             $fallback = DeliveryAddress::query()
    //                 ->where('customer_id', $customerId)
    //                 ->latest('id')
    //                 ->first();

    //             if ($fallback) {
    //                 $fallback->is_default = true;
    //                 $fallback->save();
    //             }
    //         }

    //         DB::commit();

    //         return $this->successResponse('Delivery address deleted successfully');
    //     } catch (Throwable $exception) {
    //         DB::rollBack();

    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to delete delivery address right now. Please try again.'
    //         );
    //     }
    // }
    // public function destroy(Request $request, int $id): JsonResponse
    // {
    //     DB::beginTransaction();
    
    //     try {
    
    //         $lang = strtolower(
    //             $request->header('lang')
    //             ?? $request->header('Accept-Language', 'en')
    //         );
    
    //         $customerId = (int) $request->user()->id;
    
    //         $address = DeliveryAddress::query()
    //             ->where('customer_id', $customerId)
    //             ->where('id', $id)
    //             ->first();
    
    //         if (! $address) {
    
    //             DB::rollBack();
    
    //             return $this->errorResponse(
    //                 $lang === 'hi'
    //                     ? 'डिलीवरी पता नहीं मिला या आपको इसकी अनुमति नहीं है।'
    //                     : 'Delivery address not found or unauthorized',
    //                 404
    //             );
    //         }
    
    //         $wasDefault = (bool) $address->is_default;
    
    //         $address->delete();
    
    //         if ($wasDefault) {
    
    //             $fallback = DeliveryAddress::query()
    //                 ->where('customer_id', $customerId)
    //                 ->latest('id')
    //                 ->first();
    
    //             if ($fallback) {
    //                 $fallback->is_default = true;
    //                 $fallback->save();
    //             }
    //         }
    
    //         DB::commit();
    
    //         return $this->successResponse(
    //             $lang === 'hi'
    //                 ? 'डिलीवरी पता सफलतापूर्वक हटा दिया गया।'
    //                 : 'Delivery address deleted successfully'
    //         );
    
    //     } catch (Throwable $exception) {
    
    //         DB::rollBack();
    
    //         return $this->exceptionResponse(
    //             $exception,
    //             $lang === 'hi'
    //                 ? 'अभी डिलीवरी पता हटाया नहीं जा सका। कृपया पुनः प्रयास करें।'
    //                 : 'Unable to delete delivery address right now. Please try again.'
    //         );
    //     }
    // }
    public function destroy(Request $request, int $id): JsonResponse
{
    DB::beginTransaction();

    try {

        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );

        $customerId = (int) $request->user()->id;

        $address = DeliveryAddress::query()
            ->where('customer_id', $customerId)
            ->where('id', $id)
            ->first();

        if (! $address) {

            DB::rollBack();

            return $this->errorResponse(
                $lang === 'hi'
                    ? 'डिलीवरी पता नहीं मिला या आपको इसकी अनुमति नहीं है।'
                    : 'Delivery address not found or unauthorized',
                404
            );
        }

        $wasDefault = (bool) $address->is_default;

        // Permanently delete the record
        $address->forceDelete();

        // Set another address as default if deleted address was default
        if ($wasDefault) {

            $fallback = DeliveryAddress::query()
                ->where('customer_id', $customerId)
                ->latest('id')
                ->first();

            if ($fallback) {
                $fallback->update([
                    'is_default' => true,
                ]);
            }
        }

        DB::commit();

        return $this->successResponse(
            $lang === 'hi'
                ? 'डिलीवरी पता सफलतापूर्वक हटा दिया गया।'
                : 'Delivery address deleted successfully'
        );

    } catch (Throwable $exception) {

        DB::rollBack();

        return $this->exceptionResponse(
            $exception,
            isset($lang) && $lang === 'hi'
                ? 'अभी डिलीवरी पता हटाया नहीं जा सका। कृपया पुनः प्रयास करें।'
                : 'Unable to delete delivery address right now. Please try again.'
        );
    }
}
}

