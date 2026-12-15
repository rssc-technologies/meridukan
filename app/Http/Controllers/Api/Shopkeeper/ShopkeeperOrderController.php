<?php

namespace App\Http\Controllers\Api\Shopkeeper;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\Shopkeeper\SearchOrderRequest;
use App\Http\Requests\Api\Shopkeeper\UpdateOrderStatusRequest;
use App\Http\Resources\ShopkeeperOrderResource;
use App\Models\Order;
use App\Models\UserNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use App\Models\User;
use Google\Cloud\Translate\V2\TranslateClient;
use App\Services\GoogleTranslateService;

class ShopkeeperOrderController extends BaseApiController
{
    protected GoogleTranslateService $googleTranslateService;
    public function __construct(GoogleTranslateService $googleTranslateService)
    {
        $this->googleTranslateService = $googleTranslateService;
    }
    // public function index(Request $request): JsonResponse
    // {
    //     try {
    //         $shopkeeperId = (int) $request->user()->id;
    //         $perPage = max(1, min((int) $request->integer('per_page', 10), 100));
    
    //         $status = $request->get('status');
    
    //         $ordersQuery = $this->baseOrdersQuery($shopkeeperId);
        
    //         if (!empty($status)) {
    
    //             // Today's orders
    //             if ($status === 'new_order') {
    //                 $ordersQuery->whereDate('created_at', today());
    //             }
    
    //             // Status filter
    //             elseif (in_array($status, [
    //                 'pending',
    //                 'cancelled',
    //                 'confirmed',
    //             ])) {
    //                 $ordersQuery->where('status', $status);
    //             }
    //         }
    
    //         $orders = $ordersQuery
    //             ->latest('id')
    //             ->paginate($perPage);
    
    //         return $this->successResponse('Data fetched successfully', [
    //             'orders' => ShopkeeperOrderResource::collection($orders->getCollection())->resolve(),
    //             'pagination' => [
    //                 'current_page' => $orders->currentPage(),
    //                 'last_page' => $orders->lastPage(),
    //                 'per_page' => $orders->perPage(),
    //                 'total' => $orders->total(),
    //             ],
    //         ]);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to fetch orders right now. Please try again.'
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

            $shopkeeperId = (int) $request->user()->id;

            $perPage = max(
                1,
                min((int) $request->integer('per_page', 10), 100)
            );

            $status = $request->get('status');

            $ordersQuery = $this->baseOrdersQuery($shopkeeperId);

            if (!empty($status)) {

                // Today's Orders
                if ($status === 'new_order') {

                    $ordersQuery->whereDate('created_at', today());

                }

                // Status Filter
                elseif (in_array($status, [
                    'pending',
                    'cancelled',
                    'confirmed',
                ])) {

                    $ordersQuery->where('status', $status);
                }
            }

            $orders = $ordersQuery
                ->latest('id')
                ->paginate($perPage);

            return $this->successResponse(
                $lang === 'hi'
                    ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                    : 'Data fetched successfully',
                [
                    'orders' => ShopkeeperOrderResource::collection(
                        $orders->getCollection()
                    )->resolve(),

                    'pagination' => [
                        'current_page' => $orders->currentPage(),
                        'last_page' => $orders->lastPage(),
                        'per_page' => $orders->perPage(),
                        'total' => $orders->total(),
                    ],
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय ऑर्डर प्राप्त नहीं किए जा सके। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch orders right now. Please try again.'
            );
        }
    }
   

    // public function statuses(): JsonResponse
    // {
    //     $statuses = collect(Order::allowedStatuses())
    //         ->map(fn (string $status) => [
    //             'key' => $status,
    //             'label' => Order::statusLabel($status),
    //         ])
    //         ->values();

    //     return $this->successResponse('Data fetched successfully', [
    //         'statuses' => $statuses,
    //     ]);
    // }
   public function statuses(Request $request): JsonResponse
    {
        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );

        $statuses = collect(Order::allowedStatuses())
            ->map(function (string $status) use ($lang) {

                return [
                    'key' => $status,
                    'label' => $lang === 'hi'
                        ? Order::statusLabelHi($status)
                        : Order::statusLabel($status),
                ];
            })
            ->values();

        return $this->successResponse(
            $lang === 'hi'
                ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                : 'Data fetched successfully',
            [
                'statuses' => $statuses,
            ]
        );
    }

    // public function search(SearchOrderRequest $request): JsonResponse
    // {
    //     try {
    //         $shopkeeperId = (int) $request->user()->id;
    //         $keyword = trim($request->string('keyword')->value());
    //         $perPage = max(1, min((int) $request->integer('per_page', 10), 100));

    //         $orders = $this->baseOrdersQuery($shopkeeperId)
    //             ->where(function (Builder $query) use ($keyword): void {
    //                 $query->where('order_number', 'like', '%'.$keyword.'%')
    //                     ->orWhere('order_name', 'like', '%'.$keyword.'%')
    //                     ->orWhere('status', 'like', '%'.$keyword.'%')
    //                     ->orWhereHas('customer', function (Builder $customerQuery) use ($keyword): void {
    //                         $customerQuery->where('name', 'like', '%'.$keyword.'%')
    //                             ->orWhere('mobile', 'like', '%'.$keyword.'%');
    //                     })
    //                     ->orWhereHas('orderItems.product', function (Builder $productQuery) use ($keyword): void {
    //                         $productQuery->where('product_name', 'like', '%'.$keyword.'%');
    //                     });

    //                 if (is_numeric($keyword)) {
    //                     $query->orWhere('id', (int) $keyword);
    //                 }
    //             })
    //             ->latest('id')
    //             ->paginate($perPage);

    //         return $this->successResponse('Data fetched successfully', [
    //             'orders' => ShopkeeperOrderResource::collection($orders->getCollection())->resolve(),
    //             'pagination' => [
    //                 'current_page' => $orders->currentPage(),
    //                 'last_page' => $orders->lastPage(),
    //                 'per_page' => $orders->perPage(),
    //                 'total' => $orders->total(),
    //             ],
    //         ]);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to search orders right now. Please try again.'
    //         );
    //     }
    // }
    public function search(SearchOrderRequest $request): JsonResponse
    {
        try {

            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );

            $shopkeeperId = (int) $request->user()->id;

            $keyword = trim($request->string('keyword')->value());

            $perPage = max(1, min((int) $request->integer('per_page', 10), 100));

            $orders = $this->baseOrdersQuery($shopkeeperId)
                ->where(function (Builder $query) use ($keyword): void {

                    $query->where('order_number', 'like', "%{$keyword}%")
                        ->orWhere('order_name', 'like', "%{$keyword}%")
                        ->orWhere('status', 'like', "%{$keyword}%")
                        ->orWhereHas('customer', function (Builder $customerQuery) use ($keyword): void {
                            $customerQuery->where('name', 'like', "%{$keyword}%")
                                ->orWhere('name_hi', 'like', "%{$keyword}%")
                                ->orWhere('mobile', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('orderItems.product', function (Builder $productQuery) use ($keyword): void {
                            $productQuery->where('product_name', 'like', "%{$keyword}%")
                                ->orWhere('product_name_hi', 'like', "%{$keyword}%");
                        });

                    if (is_numeric($keyword)) {
                        $query->orWhere('id', (int) $keyword);
                    }
                })
                ->latest('id')
                ->paginate($perPage);

            return $this->successResponse(
                $lang === 'hi'
                    ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                    : 'Data fetched successfully',
                [
                    'orders' => ShopkeeperOrderResource::collection(
                        $orders->getCollection()
                    )->resolve(),

                    'pagination' => [
                        'current_page' => $orders->currentPage(),
                        'last_page'    => $orders->lastPage(),
                        'per_page'     => $orders->perPage(),
                        'total'        => $orders->total(),
                    ],
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय ऑर्डर खोजे नहीं जा सके। कृपया पुनः प्रयास करें।'
                    : 'Unable to search orders right now. Please try again.'
            );
        }
    }
 
    // public function updateStatus(UpdateOrderStatusRequest $request, int $id): JsonResponse
    // {
    //     DB::beginTransaction();
    
    //     try {
    //         $shopkeeperId = (int) $request->user()->id;
    
    //         $order = Order::where('shopkeeper_id', $shopkeeperId)
    //             ->where('id', $id)
    //             ->first();
    
    //         if (! $order) {
    //             DB::rollBack();
    
    //             return $this->errorResponse('Order not found', 404);
    //         }
    
    //         $newStatus = $request->status;
    
    //         // Same status already exists
    //         if ($order->status === $newStatus) {
    
    //             $message = match ($newStatus) {
    //                 'confirmed' => 'Order already accepted',
    //                 'delivered' => 'Order already delivered',
    //                 'cancelled' => 'Order already cancelled',
    //                 default => 'Order already ' . $newStatus,
    //             };
    
    //             DB::rollBack();
    
    //             return $this->errorResponse($message, 422);
    //         }
    
    //         $order->update([
    //             'status' => $newStatus,
    //         ]);
    
    //         UserNotification::create([
    //             'user_id' => $order->customer_id,
    //             'title' => 'Order Status Updated',
    //             'message' => 'Your order status has been updated to ' . ucfirst($newStatus),
    //             'type' => 'order_status_update',
    //         ]);
    
    //         DB::commit();
    
    //         return $this->successResponse('Order status updated successfully', [
    //             'order' => new ShopkeeperOrderResource(
    //                 $order->fresh()->load([
    //                     'customer:id,name,mobile'
    //                 ])->loadCount('orderItems')
    //             ),
    //         ]);
    
    //     } catch (Throwable $exception) {
    //         DB::rollBack();
    
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to update order status right now. Please try again.'
    //         );
    //     }
    // }
    public function updateStatus(UpdateOrderStatusRequest $request, int $id): JsonResponse
    {
        DB::beginTransaction();
    
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $shopkeeperId = (int) $request->user()->id;
    
            $order = Order::where('shopkeeper_id', $shopkeeperId)
                ->where('id', $id)
                ->first();
    
            if (! $order) {
    
                DB::rollBack();
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'ऑर्डर नहीं मिला।'
                        : 'Order not found',
                    404
                );
            }
            $order = Order::where('shopkeeper_id', $shopkeeperId)
                ->where('id', $id)
                ->first();
            
            if (! $order) {
            
                DB::rollBack();
            
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'ऑर्डर नहीं मिला।'
                        : 'Order not found',
                    404
                );
            }
            
            // Add this
            $customer = User::find($order->customer_id);
            $newStatus = $request->status;
    
            // Same status already exists
            if ($order->status === $newStatus) {
    
                if ($lang === 'hi') {
    
                    $message = match ($newStatus) {
                        'confirmed' => 'ऑर्डर पहले से स्वीकार किया जा चुका है।',
                        'delivered' => 'ऑर्डर पहले से डिलीवर किया जा चुका है।',
                        'cancelled' => 'ऑर्डर पहले से रद्द किया जा चुका है।',
                        default => 'ऑर्डर पहले से "' . $newStatus . '" स्थिति में है।',
                    };
    
                } else {
    
                    $message = match ($newStatus) {
                        'confirmed' => 'Order already accepted',
                        'delivered' => 'Order already delivered',
                        'cancelled' => 'Order already cancelled',
                        default => 'Order already ' . $newStatus,
                    };
                }
    
                DB::rollBack();
    
                return $this->errorResponse($message, 422);
            }
    
            $order->update([
                'status' => $newStatus,
            ]);
    
            /*
            |--------------------------------------------------------------------------
            | Customer Notification
            |--------------------------------------------------------------------------
            */
    
            if ($lang === 'hi') {
    
                $statusText = match ($newStatus) {
                    'pending' => 'लंबित',
                    'confirmed' => 'स्वीकार',
                    'delivered' => 'डिलीवर',
                    'cancelled' => 'रद्द',
                    default => $newStatus,
                };
    
                // UserNotification::create([
                //     'user_id' => $order->customer_id,
                //     'title' => 'ऑर्डर स्थिति अपडेट',
                //     'message' => 'आपके ऑर्डर की स्थिति "' . $statusText . '" कर दी गई है।',
                //     'type' => 'order_status_update',
                // ]);
                $title = 'ऑर्डर स्थिति अपडेट';

                $message = 'आपके ऑर्डर की स्थिति "' . $statusText . '" कर दी गई है。';
                
                $titleHi = $title;
                $titleEn = $this->googleTranslateService->translate($title, 'en', 'hi');
                
                $messageHi = $message;
                $messageEn = $this->googleTranslateService->translate($message, 'en', 'hi');
                
                UserNotification::create([
                    'user_id'    => $order->customer_id,
                    'title'      => $titleEn,
                    'title_hi'   => $titleHi,
                    'message'    => $messageEn,
                    'message_hi' => $messageHi,
                    'type'       => 'order_status_update',
                    'type_hi'    => 'ऑर्डर_स्थिति_अपडेट',
                ]);
    
            } else {
    
                UserNotification::create([
                    'user_id' => $order->customer_id,
                    'title' => 'Order Status Updated',
                    'message' => 'Your order status has been updated to ' . ucfirst($newStatus),
                    'type' => 'order_status_update',
                ]);
            }
    
            DB::commit();
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'ऑर्डर की स्थिति सफलतापूर्वक अपडेट की गई।'
                    : 'Order status updated successfully',
                [
                    'order' => new ShopkeeperOrderResource(
                        $order->fresh()->load([
                            'customer:id,name,mobile'
                        ])->loadCount('orderItems')
                    ),
                ]
            );
    
        } catch (Throwable $exception) {
    
            DB::rollBack();
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय ऑर्डर की स्थिति अपडेट नहीं की जा सकी। कृपया पुनः प्रयास करें।'
                    : 'Unable to update order status right now. Please try again.'
            );
        }
    }
    // public function processOrderStatusUpdate(Request $request)
    // {
    //     $request->validate([
    //         'order_id' => 'required|integer',
    //         'status' => 'required|string',
    //     ]);

    //     try {

    //         $shopkeeperId = $request->user()->id;

    //         $order = Order::where('id', $request->order_id)
    //             ->where('shopkeeper_id', $shopkeeperId)
    //             ->first();

    //         if (!$order) {
    //             return $this->errorResponse('Order not found', 404);
    //         }

    //         DB::beginTransaction();

    //         $status = $request->status;

    //         /*
    //         |-----------------------------------------------------
    //         | ACCEPTED FLOW
    //         |-----------------------------------------------------
    //         */
    //         if ($status === 'accepted') {

    //             $this->sendNotification(
    //                 $order->customer_id,
    //                 'Order Accepted',
    //                 'Your order has been accepted by shopkeeper.'
    //             );
    //         }

    //         /*
    //         |-----------------------------------------------------
    //         | CANCEL FLOW
    //         |-----------------------------------------------------
    //         */
    //         elseif ($status === 'cancelled') {

    //             $request->validate([
    //                 'reason' => 'required|string|max:255',
    //             ]);

    //             $order->update([
    //                 'status' => 'cancelled',
    //                 'shopkeeper_cancellation_reason' => $request->reason,
    //                  'cancelled_at' => now(),
    //             ]);

    //             $this->sendNotification(
    //                 $order->customer_id,
    //                 'Order Cancelled',
    //                 'Your order has been cancelled by shopkeeper.'
    //             );
    //         }

    //         /*
    //         |-----------------------------------------------------
    //         | INVALID STATUS
    //         |-----------------------------------------------------
    //         */
    //         else {
    //             DB::rollBack();
    //             return $this->errorResponse('Invalid status', 422);
    //         }

    //         DB::commit();

    //         return $this->successResponse('Order updated successfully');

    //     } catch (Throwable $e) {

    //         DB::rollBack();

    //         return $this->errorResponse(
    //             'Something went wrong, please try again',
    //             500
    //         );
    //     }
    // }
    public function processOrderStatusUpdate(Request $request)
    {
        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );
    
        $request->validate([
            'order_id' => 'required|integer',
            'status' => 'required|string',
        ]);
    
        try {
    
            $shopkeeperId = $request->user()->id;
    
            $order = Order::where('id', $request->order_id)
                ->where('shopkeeper_id', $shopkeeperId)
                ->first();
    
            if (!$order) {
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'ऑर्डर नहीं मिला।'
                        : 'Order not found',
                    404
                );
            }
    
            $customer = User::find($order->customer_id);
    
            DB::beginTransaction();
    
            $status = $request->status;
    
            /*
            |--------------------------------------------------------------------------
            | ACCEPTED
            |--------------------------------------------------------------------------
            */
    
            if ($status === 'accepted') {
    
                $order->update([
                    'status' => 'confirmed',
                ]);
    
                $this->sendNotification(
                    $order->customer_id,
                    $lang === 'hi'
                        ? 'ऑर्डर स्वीकार किया गया'
                        : 'Order Accepted',
                    $lang === 'hi'
                        ? 'आपका ऑर्डर दुकानदार द्वारा स्वीकार कर लिया गया है।'
                        : 'Your order has been accepted by shopkeeper.'
                );
                $title = $lang === 'hi'
                    ? 'ऑर्डर स्वीकार किया गया'
                    : 'Order Accepted';
                
                $message = $lang === 'hi'
                    ? 'आपका ऑर्डर दुकानदार द्वारा स्वीकार कर लिया गया है।'
                    : 'Your order has been accepted by shopkeeper.';
                
                if ($lang === 'hi') {
                
                    $titleHi = $title;
                    $titleEn = $this->googleTranslateService->translate($title, 'en', 'hi');
                
                    $messageHi = $message;
                    $messageEn = $this->googleTranslateService->translate($message, 'en', 'hi');
                
                } else {
                
                    $titleEn = $title;
                    $titleHi = $this->googleTranslateService->translate($title, 'hi', 'en');
                
                    $messageEn = $message;
                    $messageHi = $this->googleTranslateService->translate($message, 'hi', 'en');
                }
                
                UserNotification::create([
                    'user_id'    => $order->customer_id,
                    'title'      => $titleEn,
                    'title_hi'   => $titleHi,
                    'message'    => $messageEn,
                    'message_hi' => $messageHi,
                    'type'       => 'order_accepted',
                    'type_hi'    => 'ऑर्डर_स्वीकार_किया_गया',
                ]);
    
                if ($customer && !empty($customer->fcm_token)) {
    
                    try {
    
                        app(\App\Services\FirebaseService::class)->sendNotification(
                            $customer->fcm_token,
                            $lang === 'hi'
                                ? 'ऑर्डर स्वीकार किया गया'
                                : 'Order Accepted',
                            $lang === 'hi'
                                ? 'आपका ऑर्डर दुकानदार द्वारा स्वीकार कर लिया गया है।'
                                : 'Your order has been accepted by shopkeeper.'
                        );
    
                    } catch (\Throwable $e) {
    
                        \Log::error('Customer Push Error', [
                            'message' => $e->getMessage(),
                            'customer_id' => $customer->id,
                        ]);
                    }
                }
    
            }
    
            /*
            |--------------------------------------------------------------------------
            | CANCELLED
            |--------------------------------------------------------------------------
            */
    
            elseif ($status === 'cancelled') {
    
                $request->validate([
                    'shopkeeper_cancellation_reason' => 'required|string|max:255',
                ]);
    
                $reason = trim($request->shopkeeper_cancellation_reason);
    
                if ($lang === 'hi') {
    
                    $reasonHi = $this->googleTranslateService->translate(
                        $reason,
                        'hi'
                    );
    
                    $reasonEn = $this->googleTranslateService->translate(
                        $reasonHi,
                        'en',
                        'hi'
                    );
    
                } else {
    
                    $reasonEn = $this->googleTranslateService->translate(
                        $reason,
                        'en'
                    );
    
                    $reasonHi = $this->googleTranslateService->translate(
                        $reasonEn,
                        'hi',
                        'en'
                    );
                }
    
                $order->update([
                    'status' => 'cancelled',
                    'shopkeeper_cancellation_reason' => $reasonEn,
                    'shopkeeper_cancellation_reason_hi' => $reasonHi,
                    'cancelled_at' => now(),
                ]);
    
                $this->sendNotification(
                    $order->customer_id,
                    $lang === 'hi'
                        ? 'ऑर्डर रद्द किया गया'
                        : 'Order Cancelled',
                    $lang === 'hi'
                        ? 'आपका ऑर्डर दुकानदार द्वारा रद्द कर दिया गया है।'
                        : 'Your order has been cancelled by shopkeeper.'
                );
                $title = $lang === 'hi'
                    ? 'ऑर्डर रद्द किया गया'
                    : 'Order Cancelled';
                
                $message = $lang === 'hi'
                    ? 'आपका ऑर्डर दुकानदार द्वारा रद्द कर दिया गया है।'
                    : 'Your order has been cancelled by shopkeeper.';
                
                if ($lang === 'hi') {
                
                    $titleHi = $title;
                    $titleEn = $this->googleTranslateService->translate($title, 'en', 'hi');
                
                    $messageHi = $message;
                    $messageEn = $this->googleTranslateService->translate($message, 'en', 'hi');
                
                } else {
                
                    $titleEn = $title;
                    $titleHi = $this->googleTranslateService->translate($title, 'hi', 'en');
                
                    $messageEn = $message;
                    $messageHi = $this->googleTranslateService->translate($message, 'hi', 'en');
                }
                
                UserNotification::create([
                    'user_id'    => $order->customer_id,
                    'title'      => $titleEn,
                    'title_hi'   => $titleHi,
                    'message'    => $messageEn,
                    'message_hi' => $messageHi,
                    'type'       => 'order_cancelled',
                    'type_hi'    => 'ऑर्डर_रद्द_किया_गया',
                ]);
    
                if ($customer && !empty($customer->fcm_token)) {
    
                    try {
    
                        app(\App\Services\FirebaseService::class)->sendNotification(
                            $customer->fcm_token,
                            $lang === 'hi'
                                ? 'ऑर्डर रद्द किया गया'
                                : 'Order Cancelled',
                            $lang === 'hi'
                                ? 'आपका ऑर्डर दुकानदार द्वारा रद्द कर दिया गया है।'
                                : 'Your order has been cancelled by shopkeeper.'
                        );
    
                    } catch (\Throwable $e) {
    
                        \Log::error('Customer Push Error', [
                            'message' => $e->getMessage(),
                            'customer_id' => $customer->id,
                        ]);
                    }
                }
    
            } else {
    
                DB::rollBack();
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'अमान्य स्टेटस।'
                        : 'Invalid status',
                    422
                );
            }
    
            DB::commit();
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'ऑर्डर सफलतापूर्वक अपडेट किया गया।'
                    : 'Order updated successfully'
            );
    
        } catch (\Throwable $e) {
    
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            \Log::error('Process Order Status Update Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
    
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(), // Temporary for debugging
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    /*
    |-----------------------------------------------------
    | PUSH NOTIFICATION (SAFE)
    |-----------------------------------------------------
    */
    private function sendNotification($userId, $title, $message)
    {
        try {
            UserNotification::create([
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'type' => 'order_update',
            ]);

            // Agar Firebase integrate hai to yahan FCM call add karo

        } catch (\Throwable $e) {
            // silent fail (never break main flow)
        }
    }

    private function baseOrdersQuery(int $shopkeeperId): Builder
    {
        return Order::query()
            ->with([
                'customer:id,name,mobile',
                'orderItems.product:id,product_name',
            ])
            ->withCount('orderItems')
            ->where('shopkeeper_id', $shopkeeperId);
    }
}
