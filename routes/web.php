<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminShopController;
use App\Http\Controllers\Admin\AdminShopkeeperController;
use App\Http\Controllers\Admin\BasicPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShopCategoryController;
use App\Http\Controllers\Admin\ShopkeeperBillingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\Admin\BillingSettingController;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Mail;
Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');

    return 'All Laravel caches cleared successfully!';
});
Route::get('/test-email', function () {

    try {

        Mail::raw('This is a test email from Laravel.', function ($message) {
            $message->to('bhagwatiprajapat2313@gmail.com')
                    ->subject('Laravel Test Email');
        });

        return response()->json([
            'success' => true,
            'message' => 'Email sent successfully.'
        ]);

    } catch (\Throwable $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

    }

});
Route::get('/test-push', function (FirebaseService $firebase) {

    $deviceToken = "cEejk2fKRTakuXPMiNLv5T:APA91bERzmBHzBqjaYGLLErsUAHVc5HR0T6wCiij_yGH9zZkkOCSwSspdsHOxjT4NgT1Rr39ouWFfGu0dOZZOMvaExN5v7OtPlWE4Lxcfrtj-xQbjaTw1EE";

    $firebase->sendNotification(
        $deviceToken,
        'Testing Notification',
        'This is a test notification from Laravel.'
    );

    return "Notification Sent";
});
Route::get('/clear-cache', function () {

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return response()->json([
        'status' => true,
        'message' => 'All cache cleared successfully.'
    ]);
});
// frontend 
Route::get('/', [HomeController::class, 'index']);
Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about-us');
Route::get('/help', [HomeController::class, 'help'])->name('help');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/terms-conditions', [HomeController::class, 'termsConditions'])->name('terms-conditions');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy-policy'); 
Route::get('/merchant-policy', [HomeController::class, 'merchantPolicy'])->name('merchant-policy');
Route::get('/cookie-policy', [HomeController::class, 'cookiePolicy'])->name('cookie-policy');
Route::get('/delete-request-form', [HomeController::class, 'deleteRequest'])->name('delete-request-form');
Route::post('/delete-request-submit', [HomeController::class, 'deleteRequestSubmit'])->name('delete-request-submit');
Route::get('/remove-delete-request', [HomeController::class, 'removeDeleteRequest'])->name('remove-delete-request');
Route::post('/remove-delete-request-submit', [HomeController::class, 'removeDeleteRequestSubmit'])->name('remove-delete-request-submit');
Route::get('/scheduled-delete-request', [HomeController::class, 'scheduledDeleteRequest'])->name('scheduled-delete-request');


Route::post('/contact-request/store',
    [ContactRequestController::class, 'store']
)->name('contact-request.store');

// admin panal 
Route::prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', function () {
            return Auth::guard('admin')->check()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('admin.login');
        })->name('home');
        Route::middleware('guest:admin')->group(function (): void {
            Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
            Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        });
        Route::middleware(['admin', 'auth:admin'])->group(function (): void {
            
            
            Route::get('/contact-requests', [ContactRequestController::class, 'index']);
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

            Route::resource('product-categories', ProductCategoryController::class);
            Route::resource('products', ProductController::class);
            Route::resource('shop-categories', ShopCategoryController::class);
            Route::resource('basic-pages', BasicPageController::class);

            Route::resource('customers', AdminCustomerController::class);
            Route::resource('shopkeepers', AdminShopkeeperController::class);
            Route::resource('shops', AdminShopController::class);
            Route::resource('orders', AdminOrderController::class);

            Route::patch('customers/{customer}/status', [AdminCustomerController::class, 'updateStatus'])->name('customers.status');
            Route::patch('shopkeepers/{shopkeeper}/status', [AdminShopkeeperController::class, 'updateStatus'])->name('shopkeepers.status');
            Route::patch('shops/{shop}/status', [AdminShopController::class, 'updateStatus'])->name('shops.status');
            Route::patch('shops/{shop}/verification', [AdminShopController::class, 'updateVerification'])->name('shops.verification');
            Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
            Route::get('/billing', [ShopkeeperBillingController::class, 'index'])->name('billing.index');
            Route::get('/billing/{shopkeeper}', [ShopkeeperBillingController::class, 'show'])->name('billing.show');
            Route::post('/billing/{shopkeeper}/update', [ShopkeeperBillingController::class, 'update'])->name('billing.update');
            
            Route::get('/billing', [BillingSettingController::class,'index'])
            ->name('billing.index');

            Route::post('/billing', [BillingSettingController::class,'store'])
                ->name('billing.store');
            Route::post('/shopkeepers/{shopkeeper}/generate-invoice',[AdminShopkeeperController::class,'generateInvoice'])->name('shopkeepers.generate.invoice');
            Route::get('/shopkeepers/{shopkeeper}/invoice/{invoice}',[AdminShopkeeperController::class, 'invoice'])->name('shopkeepers.invoice');
           Route::get('/invoice/{invoice}',[AdminShopkeeperController::class, 'Monthlyinvoice'])->name('viewMonthlyinvoice');

            Route::get('/invoice/{invoice}/download', [AdminShopkeeperController::class, 'downloadInvoice'])->name('invoice.download');
        });
});
