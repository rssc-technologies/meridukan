<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BasicPageController;
use App\Http\Controllers\Api\Customer\CustomerCartController;
use App\Http\Controllers\Api\Customer\CustomerCategoryController;
use App\Http\Controllers\Api\Customer\CustomerDeliveryAddressController;
use App\Http\Controllers\Api\Customer\CustomerOrderController;
use App\Http\Controllers\Api\Customer\CustomerParchiController;
use App\Http\Controllers\Api\Customer\CustomerShopController;
use App\Http\Controllers\Api\ForgotPasswordController;
use App\Http\Controllers\Api\ProductCategoryController;
use App\Http\Controllers\Api\ShopCategoryController;
use App\Http\Controllers\Api\Shopkeeper\HomeController;
use App\Http\Controllers\Api\Shopkeeper\ProductController;
use App\Http\Controllers\Api\Shopkeeper\ShopkeeperAccountController;
use App\Http\Controllers\Api\Shopkeeper\ShopkeeperNotificationController;
use App\Http\Controllers\Api\Shopkeeper\ShopkeeperOrderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Services\GoogleTranslateService;

Route::get('/translate', function (GoogleTranslateService $translate) {

    $result = $translate->translate(
        'Welcome to our application',
        'hi'
    );

    return response()->json([
        'translation' => $result
    ]);
});
Route::post('/test-push', function (Request $request) {

    $request->validate([
        'fcm_token' => 'required'
    ]);

    try {

        $messaging = (new Factory)
            ->withServiceAccount(storage_path('app/firebase/firebase.json'))
            ->createMessaging();

        $message = CloudMessage::withTarget(
            'token',
            $request->fcm_token
        )
        ->withNotification(
            Notification::create(
                'Test Notification',
                'Laravel Firebase notification working successfully'
            )
        );

        $result = $messaging->send($message);

        return response()->json([
            'success' => true,
            'message' => 'Notification sent successfully',
            'result' => $result
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);

    }
});
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/profile', [\App\Http\Controllers\Api\ProfileController::class, 'viewProfile']);
    Route::post('/profile/update', [\App\Http\Controllers\Api\ProfileController::class, 'updateProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/notifications', [ShopkeeperNotificationController::class, 'index']);
    Route::post('/notifications/mark_read', [ShopkeeperNotificationController::class, 'markAsRead']);
});

Route::post('/customer/register', [AuthController::class, 'registerCustomer']);
Route::post('/shopkeeper/register', [AuthController::class, 'registerShopkeeper']);
Route::post('/login', [AuthController::class, 'login']) ->name('login');
Route::post('/customer/delete-request', [AuthController::class, 'deleteRequest']) ->name('delete-request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp']);
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword']);
Route::get('/shop-categories', [ShopCategoryController::class, 'index']);
Route::get('/product-categories', [ProductCategoryController::class, 'index']);
Route::get('/basic-pages/{slug}', [BasicPageController::class, 'show']);

// Route::middleware('auth:sanctum')->group(function (): void {
//     Route::post('/logout', [AuthController::class, 'logout']);
// });

Route::prefix('shopkeeper')
    ->middleware(['auth:sanctum', 'shopkeeper'])
    ->group(function (): void {
    // Route::post('/profile', [AuthController::class, 'updateShopkeeperProfile']);
        Route::get('/home', [HomeController::class, 'index']);
        Route::get('/invoices', [HomeController::class, 'invoiceHistory']);
        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::post('/products/import', [ProductController::class, 'import']);
        Route::post('/products/{id}/update', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
        Route::get('/products/search', [ProductController::class, 'search']);
        Route::get('/products/export', [ProductController::class, 'export']);
        Route::get('/orders', [ShopkeeperOrderController::class, 'index']);
        Route::get('/orders/statuses', [ShopkeeperOrderController::class, 'statuses']);
        Route::get('/orders/search', [ShopkeeperOrderController::class, 'search']);
        Route::post('/orders/{id}/status', [ShopkeeperOrderController::class, 'updateStatus']);
        Route::post('/order/action', [ShopkeeperOrderController::class, 'processOrderStatusUpdate']);
        Route::delete('/delete-account', [ShopkeeperAccountController::class, 'deleteAccount']);
        // payment gatway
         Route::post('/invoice/{invoice}/create-payment', [HomeController::class,'createPayment']);
         Route::post('/payment/confirm', [HomeController::class, 'confirmPayment']);
        
    });
Route::get('/test-token', function (Request $request) {
    return response()->json([
        'bearer_token' => $request->bearerToken(),
        'user' => $request->user(),
        'auth_check' => auth('sanctum')->check(),
        'auth_user_id' => auth('sanctum')->id(),
    ]);
});
Route::prefix('customer')
    ->middleware(['auth:sanctum', 'customer'])
    ->group(function (): void {
        Route::get('/categories', [CustomerCategoryController::class, 'index']);

        Route::get('/shops', [CustomerShopController::class, 'index']);
        Route::get('/shops/search', [CustomerShopController::class, 'search']);
        Route::get('/shops/{shopkeeper_id}', [CustomerShopController::class, 'show']);
        Route::post('/shops/connect', [CustomerShopController::class, 'connect']);
        Route::get('/connected-shops', [CustomerShopController::class, 'connectedShops']);
        Route::get('/shops/{shopkeeper_id}/products', [CustomerShopController::class, 'products']);

        Route::post('/cart/increment', [CustomerCartController::class, 'increment']);
        Route::post('/cart/decrement', [CustomerCartController::class, 'decrement']);
        Route::get('/cart', [CustomerCartController::class, 'index']);
        Route::delete('/cart/items/{id}', [CustomerCartController::class, 'remove']);

        Route::post('/parchi/upload', [CustomerParchiController::class, 'uploadImage']);
        Route::post('/parchi/voice-upload', [CustomerParchiController::class, 'uploadVoice']);

        Route::get('/delivery-addresses', [CustomerDeliveryAddressController::class, 'index']);
        Route::post('/delivery-addresses', [CustomerDeliveryAddressController::class, 'store']);
        Route::post('/delivery-addresses/{id}/default', [CustomerDeliveryAddressController::class, 'setDefault']);
        Route::delete('/delivery-addresses/{id}', [CustomerDeliveryAddressController::class, 'destroy']);

        Route::post('/orders/place', [CustomerOrderController::class, 'placeOrder']);
        Route::get('/orders/listOrders', [CustomerOrderController::class, 'listCustomerOrders']);
         Route::post('/order/update-status',[CustomerOrderController::class, 'updateOrderStatus']
    );
    });
