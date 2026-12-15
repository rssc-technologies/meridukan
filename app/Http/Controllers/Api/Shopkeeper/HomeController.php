<?php

namespace App\Http\Controllers\Api\Shopkeeper;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;
use App\Models\Invoice;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\DB;

class HomeController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
         
        try {

            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
            $shopkeeper = $request->user();

            $selectedDate = $request->date;
            /*
            |--------------------------------------------------------------------------
            | Previous Month Invoice Payment Check
            |--------------------------------------------------------------------------
            */
            
            $previousMonth = now()->copy()->subMonth();
            
            $pendingInvoice = Invoice::query()
                ->where('shopkeeper_id', $shopkeeper->id)
                ->where('billing_month', $previousMonth->month)
                ->where('billing_year', $previousMonth->year)
                ->where('payment_status', 'pending')
                ->first();
            $paymentRequired = $pendingInvoice ? true : false;
            
            if ($pendingInvoice) {
            
                return $this->successResponse(
                    $lang === 'hi'
                        ? 'पिछले महीने का भुगतान लंबित है।'
                        : 'Previous month payment is pending.',
                    [
            
                        'payment_required' => true,
            
                        'invoice' => [
            
                            'invoice_id' => $pendingInvoice->id,
            
                            'invoice_number' => $pendingInvoice->invoice_number,
            
                            'billing_month' => $pendingInvoice->billing_month,
            
                            'billing_year' => $pendingInvoice->billing_year,
            
                            'grand_total' => (float) $pendingInvoice->grand_total,
            
                            'payment_status' => $pendingInvoice->payment_status,
            
                        ],
                    ]
                );
            }
            

            $ordersQuery = Order::query()
                ->where('shopkeeper_id', $shopkeeper->id);

            if (!empty($selectedDate)) {
                $ordersQuery->whereDate('created_at', $selectedDate);
            }

            /*
            |--------------------------------------------------------------------------
            | Order Summary
            |--------------------------------------------------------------------------
            */

            $todayOrders = (clone $ordersQuery)->count();

            $pendingOrders = (clone $ordersQuery)
                ->where('status', 'pending')
                ->count();

            $acceptedOrders = (clone $ordersQuery)
                ->where('status', 'confirmed')
                ->count();

            $deliveredOrders = (clone $ordersQuery)
                ->where('status', 'delivered')
                ->count();

            /*
            |--------------------------------------------------------------------------
            | Revenue Summary
            |--------------------------------------------------------------------------
            */

            $todayRevenue = (clone $ordersQuery)
                ->where('status', 'delivered')
                ->sum('total_amount');

            $monthlyRevenue = Order::query()
                ->where('shopkeeper_id', $shopkeeper->id)
                ->where('status', 'delivered')
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount');

            /*
            |--------------------------------------------------------------------------
            | Recent Orders
            |--------------------------------------------------------------------------
            */

            $recentOrdersQuery = Order::query()
                ->with('customer:id,name,name_hi')
                ->where('shopkeeper_id', $shopkeeper->id);

            if (!empty($selectedDate)) {
                $recentOrdersQuery->whereDate('created_at', $selectedDate);
            }

            $recentOrders = $recentOrdersQuery
                ->latest()
                ->take(10)
                ->get()
                ->map(function ($order) use ($lang) {

                    return [

                        'order_id' => $order->id,

                        'customer_name' => $lang === 'hi'
                            ? ($order->customer?->name_hi ?: $order->customer?->name)
                            : $order->customer?->name,

                        'status' => $lang === 'hi'
                            ? ($order->status_hi ?: $order->status)
                            : $order->status,

                        'total_amount' => (float) $order->total_amount,

                        'item_count' => 0,

                        'order_time' => optional($order->created_at)->format('h:i A'),

                        'invoice_url' => $order->pdf
                            ? asset('storage/' . $order->pdf)
                            : null,
                    ];
                });

            /*
            |--------------------------------------------------------------------------
            | Response
            |--------------------------------------------------------------------------
            */

            return $this->successResponse(
                $lang === 'hi'
                    ? 'डैशबोर्ड डेटा सफलतापूर्वक प्राप्त हुआ।'
                    : 'Dashboard data fetched successfully',

                [
                     'payment_required' => $paymentRequired,
                    'shop' => [
                       
                        'id' => $shopkeeper->id,

                        'shop_name' => $lang === 'hi'
                            ? ($shopkeeper->shop_name_hi ?: $shopkeeper->shop_name)
                            : $shopkeeper->shop_name,

                        'owner_name' => $lang === 'hi'
                            ? ($shopkeeper->owner_name_hi ?: $shopkeeper->owner_name)
                            : $shopkeeper->owner_name,

                        'shop_number' => null,

                        'address' => $lang === 'hi'
                            ? ($shopkeeper->business_address_hi ?: $shopkeeper->business_address)
                            : $shopkeeper->business_address,

                        'shop_icon' => $shopkeeper->shop_img
                            ? asset('storage/' . $shopkeeper->shop_img)
                            : null,
                    ],

                    'selected_date' => $selectedDate,

                    'order_summary' => [

                        'today_orders' => $todayOrders,

                        'pending_orders' => $pendingOrders,

                        'accepted_orders' => $acceptedOrders,

                        'delivered_orders' => $deliveredOrders,
                    ],

                    'revenue_summary' => [

                        'today_revenue' => (float) $todayRevenue,

                        'monthly_revenue' => (float) $monthlyRevenue,
                    ],

                    'recent_orders' => $recentOrders,
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'डैशबोर्ड डेटा प्राप्त नहीं किया जा सका। कृपया बाद में पुनः प्रयास करें।'
                    : 'Unable to fetch dashboard data. Please try again later.'
            );
        }
    }
    public function paymentPopup(Request $request, Invoice $invoice): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $shopkeeper = $request->user();
    
            if ($invoice->shopkeeper_id != $shopkeeper->id) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'इनवॉइस नहीं मिला।'
                        : 'Invoice not found.',
                    404
                );
            }
    
            if ($invoice->payment_status === 'paid') {
    
                return $this->successResponse(
                    $lang === 'hi'
                        ? 'भुगतान पहले ही हो चुका है।'
                        : 'Invoice already paid.',
                    [
    
                        'payment_required' => false,
    
                        'invoice' => null,
    
                    ]
                );
            }
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'भुगतान विवरण सफलतापूर्वक प्राप्त हुआ।'
                    : 'Payment details fetched successfully.',
                [
    
                    'payment_required' => true,
    
                    'invoice' => [
    
                        'invoice_id' => $invoice->id,
    
                        'invoice_number' => $invoice->invoice_number,
    
                        'billing_month' => $invoice->billing_month,
    
                        'billing_year' => $invoice->billing_year,
    
                        'total_orders' => $invoice->total_orders,
    
                        'free_orders' => $invoice->free_orders,
    
                        'paid_orders' => $invoice->chargeable_orders,
    
                        'price_per_order' => (float) $invoice->price_per_order,
    
                        'subtotal' => (float) $invoice->subtotal,
    
                        'tax' => (float) $invoice->tax,
    
                        'discount' => (float) $invoice->discount,
    
                        'grand_total' => (float) $invoice->grand_total,
    
                        'payment_status' => $invoice->payment_status,
    
                        'invoice_status' => $invoice->invoice_status,
    
                        'due_date' => optional($invoice->due_date)->format('Y-m-d'),
    
                    ],
    
                    // Android is button se next API call karega
                    'payment_button' => [
    
                        'title' => $lang === 'hi'
                            ? 'अभी भुगतान करें'
                            : 'Pay Now',
    
                        'action' => 'stripe_payment',
    
                    ]
    
                ]
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'भुगतान विवरण प्राप्त नहीं किया जा सका।'
                    : 'Unable to fetch payment details.'
            );
        }
    }
    public function createPayment(Request $request, Invoice $invoice): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $shopkeeper = $request->user();
    
            /*
            |--------------------------------------------------------------------------
            | Invoice Validation
            |--------------------------------------------------------------------------
            */
    
            if ($invoice->shopkeeper_id != $shopkeeper->id) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'इनवॉइस नहीं मिला।'
                        : 'Invoice not found.',
                    404
                );
            }
    
            if ($invoice->payment_status === 'paid') {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'इस इनवॉइस का भुगतान पहले ही हो चुका है।'
                        : 'Invoice already paid.',
                    422
                );
            }
    
            if ($invoice->grand_total <= 0) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'भुगतान राशि अमान्य है।'
                        : 'Invalid payment amount.',
                    422
                );
            }
    
            /*
            |--------------------------------------------------------------------------
            | Stripe
            |--------------------------------------------------------------------------
            */
    
            Stripe::setApiKey(
                config('services.stripe.secret')
            );
    
            $amount = (int) round(
                $invoice->grand_total * 100
            );
    
            /*
            |--------------------------------------------------------------------------
            | Existing PaymentIntent
            |--------------------------------------------------------------------------
            */
    
            if ($invoice->stripe_payment_intent) {
    
                try {
    
                    $intent = PaymentIntent::retrieve(
                        $invoice->stripe_payment_intent
                    );
    
                } catch (\Exception $e) {
    
                    $intent = null;
                }
    
            } else {
    
                $intent = null;
            }
    
            /*
            |--------------------------------------------------------------------------
            | Create New PaymentIntent
            |--------------------------------------------------------------------------
            */
    
            if (! $intent) {
    
                $intent = PaymentIntent::create([
    
                    'amount' => $amount,
    
                    'currency' => 'inr',
    
                    'automatic_payment_methods' => [
    
                        'enabled' => true,
    
                    ],
    
                    'metadata' => [
    
                        'invoice_id' => $invoice->id,
    
                        'shopkeeper_id' => $shopkeeper->id,
    
                        'invoice_number' => $invoice->invoice_number,
    
                    ],
    
                ]);
    
                $invoice->update([
    
                    'stripe_payment_intent' => $intent->id,
    
                    'payment_gateway' => 'stripe',
    
                ]);
            }
    
            /*
            |--------------------------------------------------------------------------
            | Response
            |--------------------------------------------------------------------------
            */
    
            return $this->successResponse(
    
                $lang === 'hi'
                    ? 'पेमेंट प्रारंभ करने के लिए तैयार।'
                    : 'Payment initialized successfully.',
    
                [
    
                    'payment_required' => true,
    
                    'publishable_key' => config('services.stripe.key'),
    
                    'client_secret' => $intent->client_secret,
    
                    'invoice' => [
    
                        'invoice_id' => $invoice->id,
    
                        'invoice_number' => $invoice->invoice_number,
    
                        'amount' => (float) $invoice->grand_total,
    
                        'currency' => 'INR',
    
                    ],
    
                ]
    
            );
    
        } catch (ApiErrorException $exception) {
    
            return $this->errorResponse(
    
                $lang === 'hi'
                    ? 'Stripe भुगतान प्रारंभ नहीं हो सका।'
                    : 'Unable to initialize Stripe payment.',
    
                500
    
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
    
                $exception,
    
                $lang === 'hi'
                    ? 'भुगतान प्रारंभ नहीं हो सका।'
                    : 'Unable to initialize payment.'
    
            );
    
        }
    }
    public function confirmPayment(Request $request): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $request->validate([
                'invoice_id' => ['required', 'exists:invoices,id'],
            ]);
    
            $shopkeeper = $request->user();
    
            $invoice = Invoice::query()
                ->where('id', $request->invoice_id)
                ->where('shopkeeper_id', $shopkeeper->id)
                ->first();
    
            if (! $invoice) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'इनवॉइस नहीं मिला।'
                        : 'Invoice not found.',
                    404
                );
            }
    
            if ($invoice->payment_status === 'paid') {
    
                return $this->successResponse(
                    $lang === 'hi'
                        ? 'भुगतान पहले ही हो चुका है।'
                        : 'Invoice already paid.',
                    [
                        'payment_required' => false,
                    ]
                );
            }
    
            if (empty($invoice->stripe_payment_intent)) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'पेमेंट प्रारंभ नहीं किया गया।'
                        : 'Payment has not been initialized.',
                    422
                );
            }
    
            /*
            |--------------------------------------------------------------------------
            | Stripe Verify
            |--------------------------------------------------------------------------
            */
    
            Stripe::setApiKey(
                config('services.stripe.secret')
            );
    
            $paymentIntent = PaymentIntent::retrieve(
                $invoice->stripe_payment_intent
            );
    
            /*
            |--------------------------------------------------------------------------
            | Payment Success
            |--------------------------------------------------------------------------
            */
    
            if ($paymentIntent->status === 'succeeded') {
    
                DB::transaction(function () use ($invoice, $paymentIntent) {
    
                    $invoice->update([
    
                        'payment_status' => 'paid',
    
                        'invoice_status' => 'paid',
    
                        'paid_at' => now(),
    
                        'stripe_payment_id' => $paymentIntent->latest_charge,
    
                        'payment_response' => json_encode($paymentIntent),
    
                    ]);
    
                });
    
                return $this->successResponse(
    
                    'Payment completed successfully.',
    
                    [
    
                        'payment_required' => false,
    
                        'payment_status' => 'paid',
    
                        'invoice_id' => $invoice->id,
    
                        'invoice_number' => $invoice->invoice_number,
    
                    ]
    
                );
            }
    
            /*
            |--------------------------------------------------------------------------
            | Payment Pending
            |--------------------------------------------------------------------------
            */
    
            return $this->errorResponse(
    
                $lang === 'hi'
                    ? 'भुगतान अभी पूरा नहीं हुआ है।'
                    : 'Payment has not been completed yet.',
    
                422
    
            );
    
        } catch (ApiErrorException $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'Stripe सत्यापन विफल रहा।'
                    : 'Stripe verification failed.'
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'भुगतान सत्यापित नहीं किया जा सका।'
                    : 'Unable to verify payment.'
            );
        }
    }
    public function invoiceHistory(Request $request): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $shopkeeper = $request->user();
    
            $perPage = max(
                1,
                min((int) $request->integer('per_page', 10), 50)
            );
    
            $invoices = Invoice::query()
                ->where('shopkeeper_id', $shopkeeper->id)
                ->orderByDesc('billing_year')
                ->orderByDesc('billing_month')
                ->paginate($perPage);
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'इनवॉइस सफलतापूर्वक प्राप्त हुई।'
                    : 'Invoice history fetched successfully.',
                [
    
                    'invoices' => $invoices->getCollection()->map(function ($invoice) {
    
                        return [
    
                            'invoice_id' => $invoice->id,
    
                            'invoice_number' => $invoice->invoice_number,
    
                            'billing_month' => $invoice->billing_month,
    
                            'billing_year' => $invoice->billing_year,
    
                            'total_orders' => (int) $invoice->total_orders,
    
                            'free_orders' => (int) $invoice->free_orders,
    
                            'paid_orders' => (int) $invoice->chargeable_orders,
    
                            'price_per_order' => (float) $invoice->price_per_order,
    
                            'subtotal' => (float) $invoice->subtotal,
    
                            'grand_total' => (float) $invoice->grand_total,
    
                            'payment_status' => $invoice->payment_status,
    
                            'invoice_status' => $invoice->invoice_status,
    
                            'due_date' => optional($invoice->due_date)
                                ?->format('d M Y'),
    
                            'paid_at' => optional($invoice->paid_at)
                                ?->format('d M Y h:i A'),
    
                            'pdf_url' => $invoice->pdf_path
                                ? asset($invoice->pdf_path)
                                : null,
    
                            'view_url' => route(
                                'admin.viewMonthlyinvoice',
                                $invoice
                            ),
    
                            'download_url' => route(
                                'admin.invoice.download',
                                $invoice
                            ),
    
                        ];
                    }),
    
                    'pagination' => [
    
                        'current_page' => $invoices->currentPage(),
    
                        'last_page' => $invoices->lastPage(),
    
                        'per_page' => $invoices->perPage(),
    
                        'total' => $invoices->total(),
    
                    ],
    
                ]
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इनवॉइस प्राप्त नहीं की जा सकी।'
                    : 'Unable to fetch invoice history.'
            );
        }
    }
}