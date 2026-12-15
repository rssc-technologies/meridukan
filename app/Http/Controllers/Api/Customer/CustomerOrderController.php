<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\Customer\PlaceOrderRequest;
use App\Http\Resources\CustomerOrderResource;
use App\Models\CartItem;
use App\Models\DeliveryAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\UserNotification;
use App\Services\StripePaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Google\Cloud\Translate\V2\TranslateClient;
use App\Services\GoogleTranslateService;
class CustomerOrderController extends BaseApiController
{
    protected GoogleTranslateService $googleTranslateService;
    protected StripePaymentService $stripePaymentService;

    public function __construct(
        GoogleTranslateService $googleTranslateService,
        StripePaymentService $stripePaymentService
        ) {
            $this->googleTranslateService = $googleTranslateService;
            $this->stripePaymentService = $stripePaymentService;
    }

    // public function placeOrder(PlaceOrderRequest $request): JsonResponse
    // {
    // DB::beginTransaction();
    
    // try {
    
    //     $customer = $request->user();
    
    //     $shopkeeper = User::where('id', $request->shop_id)
    //         ->where('role', 'shopkeeper')
    //         ->first();
    
    //     if (!$shopkeeper) {
    
    //         DB::rollBack();
    
    //         return $this->errorResponse(
    //             'Selected shop not found.',
    //             404
    //         );
    //     }
    
    //     if (!$request->hasFile('pdf')) {
    
    //         DB::rollBack();
    
    //         return $this->errorResponse(
    //             'PDF file is required.',
    //             422
    //         );
    //     }
    
    //     try {
    //         $file = $request->file('pdf');

    //         $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
    //         $file->move(public_path('uploads/orders'), $fileName);
            
    //         $pdfPath = 'uploads/orders/' . $fileName;
            
    //         $pdfUrl = url($pdfPath);
    
    //     } catch (\Exception $e) {
    
    //         DB::rollBack();
    
    //         return $this->errorResponse(
    //             'Unable to upload PDF.',
    //             422
    //         );
    //     }
    
    //     $order = Order::create([
    //         'order_number' => $this->generateOrderNumber(),
    //         'order_name' => 'PDF Order Request',
    //         'customer_id' => $customer->id,
    //         'shopkeeper_id' => $shopkeeper->id,
    //         'delivery_address' => $request->address,
    //         'pdf' => $pdfPath,
    //         // 'subtotal' => 0,
    //         // 'total_amount' => 0,
    //         // 'estimated_price'=>$request->estimate_price,
    //         // 'payment_method' => Order::PAYMENT_METHOD_COD,
    //         // 'payment_status' => Order::PAYMENT_PENDING,
    //         // 'status' => Order::STATUS_PENDING,
    //         'placed_at' => now(),
    //     ]);
    //     $order->update([
    //         'order_number' => 'ODR' . now()->year . str_pad($order->id, 4, '0', STR_PAD_LEFT)
    //     ]);
    
    //     UserNotification::create([
    //         'user_id' => $shopkeeper->id,
    //         'title' => 'New Order Request',
    //         'message' => $customer->name .
    //             ' has sent you a new order request with PDF attachment.',
    //         'type' => 'new_order_request',
    //     ]);
    
    //     /*
    //     Push Notification
    //     */
    
    //     if (!empty($shopkeeper->fcm_token)) {
    
    //         try {
    
    //             app(\App\Services\FirebaseService::class)
    //                 ->sendNotification(
    //                     $shopkeeper->fcm_token,
    //                     'New Order Request',
    //                     $customer->name .
    //                     ' has sent you a new order request.'
    //                 );
    
    //         } catch (\Exception $e) {
    
    //             \Log::error($e->getMessage());
    //         }
    //     }
    
    //     DB::commit();
    
    //     return $this->successResponse(
    //         'Order request sent successfully.',
    //         [
    //             'order_id' => $order->id,
    //             'order_number' => $order->order_number,
    //             'pdf' => $pdfUrl,
    //         ],
    //         201
    //     );
    
    // } catch (\Throwable $exception) {
    
    //     DB::rollBack();
    
    //     \Log::error('Place Order Error', [
    //         'message' => $exception->getMessage(),
    //         'line' => $exception->getLine(),
    //         'file' => $exception->getFile(),
    //     ]);
    
    //     return $this->errorResponse(
    //         'Unable to place order right now.',
    //         500
    //     );
    // }
    
    // }
    public function placeOrder(PlaceOrderRequest $request): JsonResponse
    {
        DB::beginTransaction();
    
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $customer = $request->user();
    
            $shopkeeper = User::where('id', $request->shop_id)
                ->where('role', 'shopkeeper')
                ->first();
    
            if (!$shopkeeper) {
    
                DB::rollBack();
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'चयनित दुकान नहीं मिली।'
                        : 'Selected shop not found.',
                    404
                );
            }
    
            if (!$request->hasFile('pdf')) {
    
                DB::rollBack();
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'पीडीएफ फ़ाइल आवश्यक है।'
                        : 'PDF file is required.',
                    422
                );
            }
    
            try {
    
                $file = $request->file('pdf');
    
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    
                $file->move(public_path('uploads/orders'), $fileName);
    
                $pdfPath = 'uploads/orders/' . $fileName;
    
                $pdfUrl = url($pdfPath);
    
            } catch (\Exception $e) {
    
                DB::rollBack();
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'पीडीएफ अपलोड नहीं हो सकी।'
                        : 'Unable to upload PDF.',
                    422
                );
            }
    
            /*
            |--------------------------------------------------------------------------
            | Generate English & Hindi Values
            |--------------------------------------------------------------------------
            */
    
            $orderName = 'PDF Order Request';
    
            $deliveryAddress = trim($request->address);
    
            if ($lang === 'hi') {
    
                $orderNameHi = $this->googleTranslateService->translate($orderName, 'hi');
                $orderNameEn = $this->googleTranslateService->translate($orderNameHi, 'en', 'hi');
    
                $deliveryAddressHi = $this->googleTranslateService->translate($deliveryAddress, 'hi');
                $deliveryAddressEn = $this->googleTranslateService->translate($deliveryAddressHi, 'en', 'hi');
    
            } else {
    
                $orderNameEn = $this->googleTranslateService->translate($orderName, 'en');
                $orderNameHi = $this->googleTranslateService->translate($orderNameEn, 'hi', 'en');
    
                $deliveryAddressEn = $this->googleTranslateService->translate($deliveryAddress, 'en');
                $deliveryAddressHi = $this->googleTranslateService->translate($deliveryAddressEn, 'hi', 'en');
            }
    
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
    
                'order_name' => $orderNameEn,
                'order_name_hi' => $orderNameHi,
    
                'customer_id' => $customer->id,
                'shopkeeper_id' => $shopkeeper->id,
    
                'delivery_address' => $deliveryAddressEn,
                'delivery_address_hi' => $deliveryAddressHi,
    
                'pdf' => $pdfPath,
    
                'placed_at' => now(),
            ]);
    
            $order->update([
                'order_number' => 'ODR' . now()->year . str_pad($order->id, 4, '0', STR_PAD_LEFT)
            ]);
    
            // UserNotification::create([
            //     'user_id' => $shopkeeper->id,
            //     'title' => $lang === 'hi'
            //         ? 'नया ऑर्डर अनुरोध'
            //         : 'New Order Request',
    
            //     'message' => $lang === 'hi'
            //         ? $this->googleTranslateService->translate($customer->name, 'hi') .
            //             ' ने आपको पीडीएफ के साथ नया ऑर्डर अनुरोध भेजा है।'
            //         : $customer->name .
            //             ' has sent you a new order request with PDF attachment.',
    
            //     'type' => 'new_order_request',
            // ]);
            $title = $lang === 'hi'
                ? 'नया ऑर्डर अनुरोध'
                : 'New Order Request';
            
            $message = $lang === 'hi'
                ? $this->googleTranslateService->translate($customer->name, 'hi') .
                    ' ने आपको पीडीएफ के साथ नया ऑर्डर अनुरोध भेजा है।'
                : $customer->name .
                    ' has sent you a new order request with PDF attachment.';
            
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
                'user_id'    => $shopkeeper->id,
                'title'      => $titleEn,
                'title_hi'   => $titleHi,
                'message'    => $messageEn,
                'message_hi' => $messageHi,
                'type'       => 'new_order_request',
                'type_hi'    => 'नया_ऑर्डर_अनुरोध',
            ]);
    
            /*
            |--------------------------------------------------------------------------
            | Push Notification
            |--------------------------------------------------------------------------
            */
    
            if (!empty($shopkeeper->fcm_token)) {

                try {
            
                    \Log::info('Shopkeeper FCM Token', [
                        'shopkeeper_id' => $shopkeeper->id,
                        'token' => $shopkeeper->fcm_token,
                    ]);
            
                    $response = app(\App\Services\FirebaseService::class)
                        ->sendNotification(
                            $shopkeeper->fcm_token,
                            $lang === 'hi'
                                ? 'नया ऑर्डर अनुरोध'
                                : 'New Order Request',
            
                            $lang === 'hi'
                                ? $this->googleTranslateService->translate($customer->name, 'hi') .
                                    ' ने आपको नया ऑर्डर अनुरोध भेजा है।'
                                : $customer->name .
                                    ' has sent you a new order request.'
                        );
            
                    \Log::info('Firebase Push Success', [
                        'response' => $response,
                    ]);
            
                } catch (\Throwable $e) {
            
                    \Log::error('Firebase Push Error', [
                        'message' => $e->getMessage(),
                        'shopkeeper_id' => $shopkeeper->id,
                        'token' => $shopkeeper->fcm_token,
                    ]);
                }
            
            } else {
            
                \Log::warning('Shopkeeper FCM token is empty', [
                    'shopkeeper_id' => $shopkeeper->id,
                ]);
            }
    
            DB::commit();
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'ऑर्डर अनुरोध सफलतापूर्वक भेज दिया गया।'
                    : 'Order request sent successfully.',
                [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'pdf' => $pdfUrl,
                ],
                201
            );
    
        } catch (\Throwable $exception) {
    
            DB::rollBack();
    
            \Log::error('Place Order Error', [
                'message' => $exception->getMessage(),
                'line' => $exception->getLine(),
                'file' => $exception->getFile(),
            ]);
    
            return $this->errorResponse(
                $lang === 'hi'
                    ? 'इस समय ऑर्डर नहीं किया जा सका। कृपया पुनः प्रयास करें।'
                    : 'Unable to place order right now.',
                500
            );
        }
    }

    // public function listCustomerOrders(Request $request): JsonResponse
    // {
    //     try {
    
    //         $customerId = $request->user()->id; // logged-in customer
    //         $status = $request->get('status');
    //         $query = Order::query()
    //             ->where('customer_id', $customerId);
    
    //         // Optional status filter
    //         if (!empty($status) && in_array($status, [
    //             'pending',
    //             'accepted',
    //             'cancelled'
    //         ])) {
    //             $query->where('status', $status);
    //         }
    
    //         $orders = $query
    //             ->latest('id')
    //             ->paginate(
    //                 min(max((int) $request->get('per_page', 10), 1), 100)
    //             );
    
    //         return $this->successResponse('Orders fetched successfully', [
    //             'orders' => $orders->items(),
    //             'pagination' => [
    //                 'current_page' => $orders->currentPage(),
    //                 'last_page' => $orders->lastPage(),
    //                 'per_page' => $orders->perPage(),
    //                 'total' => $orders->total(),
    //             ]
    //         ]);
    
    //     } catch (\Throwable $e) {
    
    //         return $this->errorResponse(
    //             'Unable to fetch orders right now',
    //             500
    //         );
    //     }
    // }
    public function listCustomerOrders(Request $request): JsonResponse
    {
        try {

            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );

            $customerId = $request->user()->id;
            $status = $request->get('status');

            $query = Order::query()
                ->where('customer_id', $customerId);

            // Optional status filter
            if (!empty($status) && in_array($status, [
                'pending',
                'accepted',
                'cancelled'
            ])) {
                $query->where('status', $status);
            }

            $orders = $query
                ->latest('id')
                ->paginate(
                    min(max((int) $request->get('per_page', 10), 1), 100)
                );

            // Language wise response
            $orders->getCollection()->transform(function ($order) use ($lang) {

                $order->order_name = $lang === 'hi'
                    ? ($order->order_name_hi ?: $order->order_name)
                    : $order->order_name;

                $order->delivery_address = $lang === 'hi'
                    ? ($order->delivery_address_hi ?: $order->delivery_address)
                    : $order->delivery_address;

                $order->status = $lang === 'hi'
                    ? ($order->status_hi ?: $order->status)
                    : $order->status;

                $order->payment_status = $lang === 'hi'
                    ? ($order->payment_status_hi ?: $order->payment_status)
                    : $order->payment_status;

                $order->payment_method = $lang === 'hi'
                    ? ($order->payment_method_hi ?: $order->payment_method)
                    : $order->payment_method;

                return $order;
            });

            return $this->successResponse(
                $lang === 'hi'
                    ? 'ऑर्डर सफलतापूर्वक प्राप्त हुए।'
                    : 'Orders fetched successfully',
                [
                    'orders' => $orders->items(),
                    'pagination' => [
                        'current_page' => $orders->currentPage(),
                        'last_page' => $orders->lastPage(),
                        'per_page' => $orders->perPage(),
                        'total' => $orders->total(),
                    ]
                ]
            );

        } catch (\Throwable $e) {

            return $this->errorResponse(
                $lang === 'hi'
                    ? 'इस समय ऑर्डर प्राप्त नहीं किए जा सके। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch orders right now',
                500
            );
        }
    }

    // private function generateOrderNumber(): string
    // {
    //     return 'ODR-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6));
    // }
    private function generateOrderNumber(): string
    {
        $year = now()->year;
    
        $lastOrder = Order::whereYear('created_at', $year)
            ->latest('id')
            ->first();
    
        $nextNumber = 1;
    
        if ($lastOrder && preg_match('/ODR'.$year.'(\d+)/', $lastOrder->order_number, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }
    
        return 'ODR' . $year . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
    // public function updateOrderStatus(Request $request): JsonResponse
    // {
    //     DB::beginTransaction();
    
    //     try {
    
    //         $request->validate([
    //             'order_id' => 'required|exists:orders,id',
    //             'status' => 'required|in:accepted,cancelled',
    //             'customer_cancellation_reason' => 'required_if:status,cancelled|string|nullable',
    //         ]);
    
    //         $customer = $request->user();
    
    //         $order = Order::where('id', $request->order_id)
    //             ->where('customer_id', $customer->id)
    //             ->first();
    
    //         if (!$order) {
    //             return $this->errorResponse('Order not found.', 404);
    //         }
    
    //         /**
    //          * CASE 1: ACCEPTED → Advance Payment Required
    //          */
    //         if ($request->status === 'accepted') {
    
    //             $order->update([
    //                 'status' => 'confirmed',
    //                 'confirmed_at' => now(),
    //             ]);
    
    //             DB::commit();
    
    //             return $this->successResponse('Order confirmed after payment.', [
    //                 'order_id' => $order->id,
    //                 'status' => $order->status,
    //             ]);
    //         }
    
    //         /**
    //          * CASE 2: CANCELLED
    //          */
    //         if ($request->status === 'cancelled') {
    
    //             $order->update([
    //                 'status' => 'cancelled',
    //                 'customer_cancellation_reason' => $request->customer_cancellation_reason,
    //                  'cancelled_at' => now(),
    //             ]);
    
    //             DB::commit();
    
    //             return $this->successResponse('Order cancelled successfully.');
    //         }
    
    //         DB::rollBack();
    
    //         return $this->errorResponse('Invalid status request.', 422);
    
    //     } catch (Throwable $e) {
    
    //         DB::rollBack();
    
    //         Log::error('Order Status Update Error', [
    //             'message' => $e->getMessage(),
    //             'line' => $e->getLine(),
    //         ]);
    
    //         return $this->errorResponse('Something went wrong.', 500);
    //     }
    // }
    public function updateOrderStatus(Request $request): JsonResponse
    {
        DB::beginTransaction();
    
        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );
    
        try {
    
            $messages = $lang === 'hi'
                ? [
                    'order_id.required' => 'ऑर्डर आईडी आवश्यक है।',
                    'order_id.exists' => 'ऑर्डर नहीं मिला।',
                    'status.required' => 'स्टेटस आवश्यक है।',
                    'status.in' => 'अमान्य स्टेटस।',
                    'customer_cancellation_reason.required_if' => 'ऑर्डर रद्द करने का कारण आवश्यक है।',
                ]
                : [];
    
            $request->validate([
                'order_id' => 'required|exists:orders,id',
                'status' => 'required|in:accepted,cancelled',
                // 'customer_cancellation_reason' => 'required_if:status,cancelled|string|nullable',
            ], $messages);
    
            $customer = $request->user();
    
            $order = Order::where('id', $request->order_id)
                ->where('customer_id', $customer->id)
                ->first();
    
            if (!$order) {
    
                DB::rollBack();
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'ऑर्डर नहीं मिला।'
                        : 'Order not found.',
                    404
                );
            }
    
            /*
            |--------------------------------------------------------------------------
            | ACCEPTED
            |--------------------------------------------------------------------------
            */
    
            if ($request->status === 'accepted') {
    
                $order->update([
                    'status' => 'confirmed',
                    'confirmed_at' => now(),
                ]);
                
                // Create in-app notification
                // UserNotification::create([
                //     'user_id' => $order->shopkeeper_id,
                //     'title' => $lang === 'hi'
                //         ? 'ऑर्डर स्वीकार किया गया'
                //         : 'Order Confirmed',
                //     'message' => $lang === 'hi'
                //         ? $customer->name . ' ने आपका ऑर्डर स्वीकार कर लिया है।'
                //         : $customer->name . ' has confirmed the order.',
                //     'type' => 'order_confirmed',
                // ]);
                $title = $lang === 'hi'
                    ? 'ऑर्डर स्वीकार किया गया'
                    : 'Order Confirmed';
                
                $message = $lang === 'hi'
                    ? $customer->name . ' ने आपका ऑर्डर स्वीकार कर लिया है।'
                    : $customer->name . ' has confirmed the order.';
                
                // Generate both languages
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
                    'user_id'    => $order->shopkeeper_id,
                    'title'      => $titleEn,
                    'title_hi'   => $titleHi,
                    'message'    => $messageEn,
                    'message_hi' => $messageHi,
                    'type'       => 'order_confirmed',
                    'type_hi'    => 'ऑर्डर_स्वीकृत',
                ]);
                
                // Send Push Notification
                $shopkeeper = User::find($order->shopkeeper_id);
                
                if ($shopkeeper && !empty($shopkeeper->fcm_token)) {
                
                    try {
                
                        app(\App\Services\FirebaseService::class)->sendNotification(
                            $shopkeeper->fcm_token,
                            $lang === 'hi'
                                ? 'ऑर्डर स्वीकार किया गया'
                                : 'Order Confirmed',
                            $lang === 'hi'
                                ? $customer->name . ' ने आपका ऑर्डर स्वीकार कर लिया है।'
                                : $customer->name . ' has confirmed the order.'
                        );
                
                    } catch (\Throwable $e) {
                
                        \Log::error('Order Confirm Push Error', [
                            'message' => $e->getMessage(),
                        ]);
                    }
                }
                /*
                |--------------------------------------------------------------------------
                | Push Notification to Customer
                |--------------------------------------------------------------------------
                */
                
                if ($customer && !empty($customer->fcm_token)) {
                
                    try {
                
                        if ($lang === 'hi') {
                
                            $title = 'ऑर्डर स्थिति अपडेट';
                
                            $body = match ($newStatus) {
                                'pending'   => 'आपका ऑर्डर लंबित है।',
                                'confirmed' => 'आपका ऑर्डर स्वीकार कर लिया गया है।',
                                'delivered' => 'आपका ऑर्डर सफलतापूर्वक डिलीवर कर दिया गया है।',
                                'cancelled' => 'आपका ऑर्डर रद्द कर दिया गया है।',
                                default     => 'आपके ऑर्डर की स्थिति अपडेट कर दी गई है।',
                            };
                
                        } else {
                
                            $title = 'Order Status Updated';
                
                            $body = match ($newStatus) {
                                'pending'   => 'Your order is pending.',
                                'confirmed' => 'Your order has been accepted.',
                                'delivered' => 'Your order has been delivered successfully.',
                                'cancelled' => 'Your order has been cancelled.',
                                default     => 'Your order status has been updated.',
                            };
                        }
                
                        app(\App\Services\FirebaseService::class)->sendNotification(
                            $customer->fcm_token,
                            $title,
                            $body
                        );
                
                    } catch (\Throwable $e) {
                
                        \Log::error('Customer Push Notification Error', [
                            'customer_id' => $customer->id,
                            'order_id' => $order->id,
                            'message' => $e->getMessage(),
                        ]);
                    }
                }
                
                DB::commit();
                
                return $this->successResponse(
                    $lang === 'hi'
                        ? 'भुगतान के बाद ऑर्डर सफलतापूर्वक स्वीकार किया गया।'
                        : 'Order confirmed after payment.',
                    [
                        'order_id' => $order->id,
                        'status' => $order->status,
                    ]
                );
            }
    
            /*
            |--------------------------------------------------------------------------
            | CANCELLED
            |--------------------------------------------------------------------------
            */
    
            if ($request->status === 'cancelled') {
    
                $reason = trim($request->customer_cancellation_reason);
    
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
                    'customer_cancellation_reason' => $reasonEn,
                    'customer_cancellation_reason_hi' => $reasonHi,
                    'cancelled_at' => now(),
                ]);
                
                // Create in-app notification
                // UserNotification::create([
                //     'user_id' => $order->shopkeeper_id,
                //     'title' => $lang === 'hi'
                //         ? 'ऑर्डर रद्द किया गया'
                //         : 'Order Cancelled',
                //     'message' => $lang === 'hi'
                //         ? $customer->name . ' ने आपका ऑर्डर रद्द कर दिया है।'
                //         : $customer->name . ' has cancelled the order.',
                //     'type' => 'order_cancelled',
                // ]);
                $title = $lang === 'hi'
                    ? 'ऑर्डर रद्द किया गया'
                    : 'Order Cancelled';
                
                $message = $lang === 'hi'
                    ? $customer->name . ' ने आपका ऑर्डर रद्द कर दिया है।'
                    : $customer->name . ' has cancelled the order.';
                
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
                    'user_id'    => $order->shopkeeper_id,
                    'title'      => $titleEn,
                    'title_hi'   => $titleHi,
                    'message'    => $messageEn,
                    'message_hi' => $messageHi,
                    'type'       => 'order_cancelled',
                    'type_hi'    => 'ऑर्डर_रद्द_किया_गया',
                ]);
                
                // Send Push Notification
                $shopkeeper = User::find($order->shopkeeper_id);
                
                if ($shopkeeper && !empty($shopkeeper->fcm_token)) {
                
                    try {
                
                        app(\App\Services\FirebaseService::class)->sendNotification(
                            $shopkeeper->fcm_token,
                            $lang === 'hi'
                                ? 'ऑर्डर रद्द किया गया'
                                : 'Order Cancelled',
                            $lang === 'hi'
                                ? $customer->name . ' ने आपका ऑर्डर रद्द कर दिया है।'
                                : $customer->name . ' has cancelled the order.'
                        );
                
                    } catch (\Throwable $e) {
                
                        \Log::error('Order Cancel Push Error', [
                            'message' => $e->getMessage(),
                        ]);
                    }
                }
                
                DB::commit();
                
                return $this->successResponse(
                    $lang === 'hi'
                        ? 'ऑर्डर सफलतापूर्वक रद्द कर दिया गया।'
                        : 'Order cancelled successfully.'
                );
            }
    
            DB::rollBack();
    
            return $this->errorResponse(
                $lang === 'hi'
                    ? 'अमान्य स्टेटस अनुरोध।'
                    : 'Invalid status request.',
                422
            );
    
        } catch (Throwable $e) {
    
            DB::rollBack();
    
            Log::error('Order Status Update Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);
    
            return $this->errorResponse(
                $lang === 'hi'
                    ? 'कुछ गलत हो गया। कृपया पुनः प्रयास करें।'
                    : 'Something went wrong.',
                500
            );
        }
    }
}
