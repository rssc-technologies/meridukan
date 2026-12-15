<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\Customer\SearchShopRequest;
use App\Http\Resources\CustomerShopProductResource;
use App\Http\Resources\CustomerShopResource;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;
use App\Models\CustomerConnectedShop;
use Google\Cloud\Translate\V2\TranslateClient;
use App\Services\GoogleTranslateService;

class CustomerShopController extends BaseApiController
{
    protected GoogleTranslateService $googleTranslateService;
    public function __construct(GoogleTranslateService $googleTranslateService)
    {
        $this->googleTranslateService = $googleTranslateService;
    }
    // public function index(Request $request): JsonResponse
    // {
    //     try {

    //         $lang = strtolower(
    //             $request->header('lang')
    //             ?? $request->header('Accept-Language', 'en')
    //         );

    //         $customer = $request->user();

    //         if (!$customer->latitude || !$customer->longitude) {

    //             return $this->successResponse(
    //                 $lang === 'hi'
    //                     ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
    //                     : 'Data fetched successfully',
    //                 [
    //                     'shops' => [],
    //                 ]
    //             );
    //         }

    //         $latitude = (float) $customer->latitude;
    //         $longitude = (float) $customer->longitude;

    //         $connectedShopIds = CustomerConnectedShop::where('customer_id', $customer->id)
    //             ->pluck('shopkeeper_id')
    //             ->toArray();

    //         $shops = $this->shopkeepersBaseQuery()

    //             ->when(!empty($connectedShopIds), function ($query) use ($connectedShopIds) {
    //                 $query->whereNotIn('id', $connectedShopIds);
    //             })

    //             ->when($request->filled('shop_category_id'), function ($query) use ($request) {
    //                 $query->where('shop_category_id', $request->shop_category_id);
    //             })

    //             ->selectRaw(
    //                 '(6371 * acos(
    //                     cos(radians(?))
    //                     * cos(radians(latitude))
    //                     * cos(radians(longitude) - radians(?))
    //                     + sin(radians(?))
    //                     * sin(radians(latitude))
    //                 )) AS distance',
    //                 [$latitude, $longitude, $latitude]
    //             )

    //             ->whereNotNull('latitude')
    //             ->whereNotNull('longitude')
    //             ->orderBy('distance', 'asc')
    //             ->get();

    //         return $this->successResponse(
    //             $lang === 'hi'
    //                 ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
    //                 : 'Data fetched successfully',
    //             [
    //                 'shops' => CustomerShopResource::collection($shops)->resolve(),
    //             ]
    //         );

    //     } catch (Throwable $exception) {

    //         return $this->exceptionResponse(
    //             $exception,
    //             $lang === 'hi'
    //                 ? 'इस समय दुकानों की जानकारी प्राप्त नहीं की जा सकी। कृपया पुनः प्रयास करें।'
    //                 : 'Unable to fetch shops right now. Please try again.'
    //         );
    //     }
    // }
    public function index(Request $request): JsonResponse
    { 
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
      
            $customer = $request->user();
     
            if (!$customer->latitude || !$customer->longitude) {
    
                return $this->successResponse(
                    $lang === 'hi'
                        ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                        : 'Data fetched successfully',
                    [
                        'shops' => [],
                    ]
                );
            }
    
            $latitude = (float) $customer->latitude;
            $longitude = (float) $customer->longitude;
    
            $connectedShopIds = CustomerConnectedShop::where('customer_id', $customer->id)
                ->pluck('shopkeeper_id')
                ->toArray();
    
            // Previous Month
            $previousMonth = now()->subMonth();
    
            $shops = $this->shopkeepersBaseQuery()
    
                // Hide shop if previous month's invoice is pending
                ->whereDoesntHave('invoices', function ($query) use ($previousMonth) {
    
                    $query->where('billing_month', $previousMonth->month)
                        ->where('billing_year', $previousMonth->year)
                        ->where('payment_status', 'pending');
    
                })
    
                ->when(!empty($connectedShopIds), function ($query) use ($connectedShopIds) {
                    $query->whereNotIn('id', $connectedShopIds);
                })
    
                ->when($request->filled('shop_category_id'), function ($query) use ($request) {
                    $query->where('shop_category_id', $request->shop_category_id);
                })
    
                ->selectRaw(
                    '(6371 * acos(
                        cos(radians(?))
                        * cos(radians(latitude))
                        * cos(radians(longitude) - radians(?))
                        + sin(radians(?))
                        * sin(radians(latitude))
                    )) AS distance',
                    [$latitude, $longitude, $latitude]
                )
    
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderBy('distance', 'asc')
                ->get();
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                    : 'Data fetched successfully',
                [
                    'shops' => CustomerShopResource::collection($shops)->resolve(),
                ]
            );
    
        } catch (Throwable $exception) {
            echo $exception;
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय दुकानों की जानकारी प्राप्त नहीं की जा सकी। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch shops right now. Please try again.'
            );
        }
    }
    private function isShopOpen()
    {
        if (!$this->opening_time || !$this->closing_time) {
            return false;
        }
    
        $now = now()->format('H:i:s');
    
        return $now >= $this->opening_time &&
               $now <= $this->closing_time;
    }

    public function search(SearchShopRequest $request): JsonResponse
    {
        try {
            $keyword = trim($request->string('keyword')->value());
            $perPage = max(1, min((int) $request->integer('per_page', 10), 100));

            $shops = $this->shopkeepersBaseQuery()
                ->where(function (Builder $query) use ($keyword): void {
                    $query->where('shop_name', 'like', '%'.$keyword.'%')
                        ->orWhere('owner_name', 'like', '%'.$keyword.'%')
                        ->orWhere('mobile', 'like', '%'.$keyword.'%')
                        ->orWhere('business_address', 'like', '%'.$keyword.'%')
                        ->orWhereHas('shopCategory', function (Builder $shopCategoryQuery) use ($keyword): void {
                            $shopCategoryQuery->where('name', 'like', '%'.$keyword.'%');
                        });
                })
                ->latest('id')
                ->paginate($perPage);

            return $this->successResponse('Data fetched successfully', [
                'shops' => CustomerShopResource::collection($shops->getCollection())->resolve(),
                'pagination' => [
                    'current_page' => $shops->currentPage(),
                    'last_page' => $shops->lastPage(),
                    'per_page' => $shops->perPage(),
                    'total' => $shops->total(),
                ],
            ]);
        } catch (Throwable $exception) {
            return $this->exceptionResponse(
                $exception,
                'Unable to search shops right now. Please try again.'
            );
        }
    }

    // public function show(Request $request, int $shopkeeper_id): JsonResponse
    // {
    //     try {

    //         $lang = strtolower(
    //             $request->header('lang')
    //             ?? $request->header('Accept-Language', 'en')
    //         );

    //         $shopkeeper = $this->shopkeepersBaseQuery()
    //             ->where('id', $shopkeeper_id)
    //             ->first();

    //         if (! $shopkeeper) {
    //             return $this->errorResponse(
    //                 $lang === 'hi'
    //                     ? 'दुकान नहीं मिली या उपलब्ध नहीं है।'
    //                     : 'Shop not found or unavailable',
    //                 404
    //             );
    //         }

    //         $isConnected = CustomerConnectedShop::query()
    //             ->where('customer_id', $request->user()->id)
    //             ->where('shopkeeper_id', $shopkeeper_id)
    //             ->exists();

    //         $previewProducts = Product::query()
    //             ->with('category:id,name,name_hi')
    //             ->where('shopkeeper_id', $shopkeeper_id)
    //             ->where('status', Product::STATUS_ACTIVE)
    //             ->latest('id')
    //             ->limit(5)
    //             ->get();

    //         $cartQuantities = CartItem::query()
    //             ->where('customer_id', (int) $request->user()->id)
    //             ->whereIn('product_id', $previewProducts->pluck('id'))
    //             ->pluck('quantity', 'product_id');

    //         $previewProducts->each(function (Product $product) use ($cartQuantities): void {
    //             $product->setAttribute(
    //                 'cart_quantity',
    //                 (int) ($cartQuantities[$product->id] ?? 0)
    //             );
    //         });

    //         return $this->successResponse(
    //             $lang === 'hi'
    //                 ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
    //                 : 'Data fetched successfully',
    //             [
    //                 'shop' => [
    //                     'shopkeeper_id' => $shopkeeper->id,

    //                     'shop_name' => $lang === 'hi'
    //                         ? ($shopkeeper->shop_name_hi ?: $shopkeeper->shop_name)
    //                         : $shopkeeper->shop_name,

    //                     'owner_name' => $lang === 'hi'
    //                         ? ($shopkeeper->owner_name_hi ?: $shopkeeper->owner_name)
    //                         : $shopkeeper->owner_name,

    //                     'mobile' => $shopkeeper->mobile,

    //                     'email' => $shopkeeper->email,

    //                     'shop_category' => $lang === 'hi'
    //                         ? ($shopkeeper->shopCategory?->name_hi ?: $shopkeeper->shopCategory?->name)
    //                         : $shopkeeper->shopCategory?->name,

    //                     'business_address' => $lang === 'hi'
    //                         ? ($shopkeeper->business_address_hi ?: $shopkeeper->business_address)
    //                         : $shopkeeper->business_address,

    //                     'isConnected' => $isConnected,

    //                     'total_products' => (int) ($shopkeeper->shopkeeper_products_count ?? 0),

    //                     'products_preview' => CustomerShopProductResource::collection($previewProducts)->resolve(),
    //                 ],
    //             ]
    //         );

    //     } catch (Throwable $exception) {

    //         return $this->exceptionResponse(
    //             $exception,
    //             $lang === 'hi'
    //                 ? 'इस समय दुकान की जानकारी प्राप्त नहीं की जा सकी। कृपया पुनः प्रयास करें।'
    //                 : 'Unable to fetch shop details right now. Please try again.'
    //         );
    //     }
    // }
    public function show(Request $request, int $shopkeeper_id): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $previousMonth = now()->subMonth();
    
            $shopkeeper = $this->shopkeepersBaseQuery()
    
                ->where('id', $shopkeeper_id)
    
                ->whereDoesntHave('invoices', function ($query) use ($previousMonth) {
    
                    $query->where('billing_month', $previousMonth->month)
                        ->where('billing_year', $previousMonth->year)
                        ->where('payment_status', 'pending');
    
                })
    
                ->first();
    
            if (! $shopkeeper) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'दुकान उपलब्ध नहीं है। कृपया बाद में पुनः प्रयास करें।'
                        : 'Shop is currently unavailable. Please try again later.',
                    404
                );
            }
    
            $isConnected = CustomerConnectedShop::query()
                ->where('customer_id', $request->user()->id)
                ->where('shopkeeper_id', $shopkeeper_id)
                ->exists();
    
            $previewProducts = Product::query()
                ->with('category:id,name,name_hi')
                ->where('shopkeeper_id', $shopkeeper_id)
                ->where('status', Product::STATUS_ACTIVE)
                ->latest('id')
                ->limit(5)
                ->get();
    
            $cartQuantities = CartItem::query()
                ->where('customer_id', (int) $request->user()->id)
                ->whereIn('product_id', $previewProducts->pluck('id'))
                ->pluck('quantity', 'product_id');
    
            $previewProducts->each(function (Product $product) use ($cartQuantities): void {
    
                $product->setAttribute(
                    'cart_quantity',
                    (int) ($cartQuantities[$product->id] ?? 0)
                );
    
            });
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                    : 'Data fetched successfully',
                [
                    'shop' => [
    
                        'shopkeeper_id' => $shopkeeper->id,
    
                        'shop_name' => $lang === 'hi'
                            ? ($shopkeeper->shop_name_hi ?: $shopkeeper->shop_name)
                            : $shopkeeper->shop_name,
    
                        'owner_name' => $lang === 'hi'
                            ? ($shopkeeper->owner_name_hi ?: $shopkeeper->owner_name)
                            : $shopkeeper->owner_name,
    
                        'mobile' => $shopkeeper->mobile,
    
                        'email' => $shopkeeper->email,
    
                        'shop_category' => $lang === 'hi'
                            ? ($shopkeeper->shopCategory?->name_hi ?: $shopkeeper->shopCategory?->name)
                            : $shopkeeper->shopCategory?->name,
    
                        'business_address' => $lang === 'hi'
                            ? ($shopkeeper->business_address_hi ?: $shopkeeper->business_address)
                            : $shopkeeper->business_address,
    
                        'isConnected' => $isConnected,
    
                        'total_products' => (int) ($shopkeeper->shopkeeper_products_count ?? 0),
    
                        'products_preview' => CustomerShopProductResource::collection($previewProducts)->resolve(),
                    ],
                ]
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय दुकान की जानकारी प्राप्त नहीं की जा सकी। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch shop details right now. Please try again.'
            );
        }
    }

    public function products(Request $request, int $shopkeeper_id): JsonResponse
    {
        try {
            $shopkeeper = $this->shopkeepersBaseQuery()->where('id', $shopkeeper_id)->first();

            if (! $shopkeeper) {
                return $this->errorResponse('Shop not found or unavailable', 404);
            }

            $perPage = max(1, min((int) $request->integer('per_page', 10), 100));

            $products = Product::query()
                ->with('category:id,name')
                ->where('shopkeeper_id', $shopkeeper_id)
                ->where('status', Product::STATUS_ACTIVE)
                ->latest('id')
                ->paginate($perPage);

            $cartQuantities = CartItem::query()
                ->where('customer_id', (int) $request->user()->id)
                ->whereIn('product_id', $products->getCollection()->pluck('id'))
                ->pluck('quantity', 'product_id');

            $products->getCollection()->each(function (Product $product) use ($cartQuantities): void {
                $product->setAttribute('cart_quantity', (int) ($cartQuantities[$product->id] ?? 0));
            });

            return $this->successResponse('Data fetched successfully', [
                'products' => CustomerShopProductResource::collection($products->getCollection())->resolve(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ],
            ]);
        } catch (Throwable $exception) {
            return $this->exceptionResponse(
                $exception,
                'Unable to fetch shop products right now. Please try again.'
            );
        }
    }

    private function shopkeepersBaseQuery(): Builder
    {
        return User::query()
            ->with('shopCategory:id,name,name_hi,slug')
            ->withCount(['shopkeeperProducts' => function (Builder $query): void {
                $query->where('status', Product::STATUS_ACTIVE);
            }])
            ->where('role', User::TYPE_SHOPKEEPER)
            ->where('status', User::STATUS_ACTIVE);
    }
    // public function connect(Request $request): JsonResponse
    // {
    //     try {
    //         $request->validate([
    //             'shopkeeper_id' => 'required|integer|exists:users,id',
    //         ]);

    //         $customer = $request->user();

    //         $shopkeeper = User::where('id', $request->shopkeeper_id)
    //             ->where(function ($query) {
    //                 $query->where('role', 'shopkeeper')
    //                     ->orWhere('role', User::TYPE_SHOPKEEPER);
    //             })
    //             ->first();

    //         if (!$shopkeeper) {
    //             return response()->json([
    //                 'status' => 'fail',
    //                 'message' => 'Invalid shopkeeper selected.',
    //             ], 422);
    //         }

    //         if ($customer->id == $shopkeeper->id) {
    //             return response()->json([
    //                 'status' => 'fail',
    //                 'message' => 'You cannot connect with your own shop.',
    //             ], 422);
    //         }

    //         $connection = CustomerConnectedShop::firstOrCreate([
    //             'customer_id' => $customer->id,
    //             'shopkeeper_id' => $shopkeeper->id,
    //         ]);

    //         return response()->json([
    //             'status' => 'success',
    //             'message' => 'Shop connected successfully.',
    //             'data' => [
    //                 'connection_id' => $connection->id,
    //                 'shopkeeper_id' => $shopkeeper->id,
    //                 'shop_name' => $shopkeeper->shop_name,
    //             ],
    //         ], 200);

    //     } catch (Throwable $exception) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Unable to connect shop right now.',
    //             'error' => $exception->getMessage(),
    //         ], 500);
    //     }
    // }
    public function connect(Request $request): JsonResponse
    {
        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );
    
        $messages = $lang === 'hi'
            ? [
                'shopkeeper_id.required' => 'दुकानदार का चयन करना आवश्यक है।',
                'shopkeeper_id.integer' => 'दुकानदार आईडी मान्य नहीं है।',
                'shopkeeper_id.exists' => 'चयनित दुकानदार मौजूद नहीं है।',
            ]
            : [];
    
        $validator = Validator::make(
            $request->all(),
            [
                'shopkeeper_id' => 'required|integer|exists:users,id',
            ],
            $messages
        );
    
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $lang === 'hi'
                    ? 'वैलिडेशन त्रुटि।'
                    : 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }
    
        try {
    
            $customer = $request->user();
    
            $shopkeeper = User::where('id', $request->shopkeeper_id)
                ->where(function ($query) {
                    $query->where('role', 'shopkeeper')
                        ->orWhere('role', User::TYPE_SHOPKEEPER);
                })
                ->first();
    
            if (!$shopkeeper) {
    
                return response()->json([
                    'status' => false,
                    'message' => $lang === 'hi'
                        ? 'अमान्य दुकानदार चुना गया है।'
                        : 'Invalid shopkeeper selected.',
                ], 422);
            }
    
            if ($customer->id == $shopkeeper->id) {
    
                return response()->json([
                    'status' => false,
                    'message' => $lang === 'hi'
                        ? 'आप अपनी ही दुकान से कनेक्ट नहीं हो सकते।'
                        : 'You cannot connect with your own shop.',
                ], 422);
            }
    
            $connection = CustomerConnectedShop::firstOrCreate([
                'customer_id' => $customer->id,
                'shopkeeper_id' => $shopkeeper->id,
            ]);
    
            return response()->json([
                'status' => true,
                'message' => $lang === 'hi'
                    ? 'दुकान सफलतापूर्वक कनेक्ट हो गई।'
                    : 'Shop connected successfully.',
                'data' => [
                    'connection_id' => $connection->id,
                    'shopkeeper_id' => $shopkeeper->id,
                    'shop_name' => $lang === 'hi'
                        ? ($shopkeeper->shop_name_hi ?: $shopkeeper->shop_name)
                        : $shopkeeper->shop_name,
                ],
            ], 200);
    
        } catch (Throwable $exception) {
    
            return response()->json([
                'status' => false,
                'message' => $lang === 'hi'
                    ? 'इस समय दुकान से कनेक्ट नहीं हो सके। कृपया पुनः प्रयास करें।'
                    : 'Unable to connect shop right now.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
    // public function connectedShops(Request $request): JsonResponse
    // {
    //     try {

    //         $lang = strtolower(
    //             $request->header('lang')
    //             ?? $request->header('Accept-Language', 'en')
    //         );

    //         $perPage = max(1, min((int) $request->integer('per_page', 10), 100));

    //         $customer = $request->user();
    //         $latitude = (float) $customer->latitude;
    //         $longitude = (float) $customer->longitude;

    //         $shopkeeperIds = CustomerConnectedShop::where('customer_id', $customer->id)
    //             ->pluck('shopkeeper_id')
    //             ->toArray();

    //         if (empty($shopkeeperIds)) {

    //             return $this->successResponse(
    //                 $lang === 'hi'
    //                     ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
    //                     : 'Data fetched successfully',
    //                 [
    //                     'shops' => [],
    //                     'pagination' => [
    //                         'current_page' => 1,
    //                         'last_page' => 1,
    //                         'per_page' => $perPage,
    //                         'total' => 0,
    //                     ],
    //                 ]
    //             );
    //         }

    //         $shops = $this->shopkeepersBaseQuery()

    //             ->whereIn('id', $shopkeeperIds)

    //             ->when($request->filled('shop_category_id'), function ($query) use ($request) {
    //                 $query->where('shop_category_id', $request->shop_category_id);
    //             })

    //             ->selectRaw(
    //                 '(6371 * acos(
    //                     cos(radians(?))
    //                     * cos(radians(latitude))
    //                     * cos(radians(longitude) - radians(?))
    //                     + sin(radians(?))
    //                     * sin(radians(latitude))
    //                 )) AS distance',
    //                 [$latitude, $longitude, $latitude]
    //             )

    //             ->whereNotNull('latitude')
    //             ->whereNotNull('longitude')

    //             ->orderBy('distance', 'asc')
    //             ->paginate($perPage);

    //         return $this->successResponse(
    //             $lang === 'hi'
    //                 ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
    //                 : 'Data fetched successfully',
    //             [
    //                 'shops' => CustomerShopResource::collection($shops->getCollection())->resolve(),

    //                 'pagination' => [
    //                     'current_page' => $shops->currentPage(),
    //                     'last_page' => $shops->lastPage(),
    //                     'per_page' => $shops->perPage(),
    //                     'total' => $shops->total(),
    //                 ],
    //             ]
    //         );

    //     } catch (Throwable $exception) {

    //         return $this->exceptionResponse(
    //             $exception,
    //             $lang === 'hi'
    //                 ? 'इस समय कनेक्टेड दुकानों की जानकारी प्राप्त नहीं की जा सकी। कृपया पुनः प्रयास करें।'
    //                 : 'Unable to fetch connected shops right now. Please try again.'
    //         );
    //     }
    // }
    public function connectedShops(Request $request): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $perPage = max(1, min((int) $request->integer('per_page', 10), 100));
    
            $customer = $request->user();
            $latitude = (float) $customer->latitude;
            $longitude = (float) $customer->longitude;
    
            $shopkeeperIds = CustomerConnectedShop::where('customer_id', $customer->id)
                ->pluck('shopkeeper_id')
                ->toArray();
    
            if (empty($shopkeeperIds)) {
    
                return $this->successResponse(
                    $lang === 'hi'
                        ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                        : 'Data fetched successfully',
                    [
                        'shops' => [],
                        'pagination' => [
                            'current_page' => 1,
                            'last_page' => 1,
                            'per_page' => $perPage,
                            'total' => 0,
                        ],
                    ]
                );
            }
    
            // Previous Month
            $previousMonth = now()->subMonth();
    
            $shops = $this->shopkeepersBaseQuery()
    
                ->whereIn('id', $shopkeeperIds)
    
                // Hide shop if previous month's invoice is pending
                ->whereDoesntHave('invoices', function ($query) use ($previousMonth) {
    
                    $query->where('billing_month', $previousMonth->month)
                        ->where('billing_year', $previousMonth->year)
                        ->where('payment_status', 'pending');
    
                })
    
                ->when($request->filled('shop_category_id'), function ($query) use ($request) {
                    $query->where('shop_category_id', $request->shop_category_id);
                })
    
                ->selectRaw(
                    '(6371 * acos(
                        cos(radians(?))
                        * cos(radians(latitude))
                        * cos(radians(longitude) - radians(?))
                        + sin(radians(?))
                        * sin(radians(latitude))
                    )) AS distance',
                    [$latitude, $longitude, $latitude]
                )
    
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
    
                ->orderBy('distance', 'asc')
                ->paginate($perPage);
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                    : 'Data fetched successfully',
                [
                    'shops' => CustomerShopResource::collection($shops->getCollection())->resolve(),
    
                    'pagination' => [
                        'current_page' => $shops->currentPage(),
                        'last_page' => $shops->lastPage(),
                        'per_page' => $shops->perPage(),
                        'total' => $shops->total(),
                    ],
                ]
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय कनेक्टेड दुकानों की जानकारी प्राप्त नहीं की जा सकी। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch connected shops right now. Please try again.'
            );
        }
    }
}
