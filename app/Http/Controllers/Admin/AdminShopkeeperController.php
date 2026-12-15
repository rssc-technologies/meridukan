<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\ShopCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;
use Carbon\Carbon;
use App\Models\BillingSetting;
use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use App\Services\BillingService;

class AdminShopkeeperController extends Controller
{
    protected BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        if (! in_array($status, [User::STATUS_ACTIVE, User::STATUS_INACTIVE], true)) {
            $status = '';
        }

        $shopkeepers = $this->applyShopkeeperScope(User::query())
        ->withCount([
            'shopkeeperShops as total_shops_count',
            'shopkeeperOrders as total_orders_count'
        ])
         ->with([
        'invoices' => function ($query) {
            $query->where('billing_month', now()->month)
                  ->where('billing_year', now()->year);
            }
        ])
        ->when($search !== '', function (Builder $query) use ($search): void {
            $query->where(function (Builder $subQuery) use ($search): void {
                $subQuery->where('name', 'like', '%'.$search.'%')
                    ->orWhere('mobile', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('shop_name', 'like', '%'.$search.'%');
            });
        })
        ->when($status !== '', function (Builder $query) use ($status): void {
            $query->where(function (Builder $statusQuery) use ($status): void {
                $statusQuery->where('status', $status)
                    ->orWhere('account_status', $status);
            });
        })
        ->latest('id')
        ->paginate(10)
        ->withQueryString();
        
        
        
        
        $currentBilling = BillingSetting::find(1);
        $freeOrders = $currentBilling?->free_orders_per_month ?? 0;
        
        $pricePerOrder = $currentBilling?->price_per_extra_order ?? 0;
        
        $shopkeepers->getCollection()->transform(function ($shopkeeper) use ($freeOrders,$pricePerOrder){
        
            $currentMonthOrders = $shopkeeper
                ->shopkeeperOrders()
                ->whereMonth('created_at',now()->month)
                ->whereYear('created_at',now()->year)
                ->count();
        
            $paidOrders=max(
                0,
                $currentMonthOrders-$freeOrders
            );
        
            $amount=$paidOrders*$pricePerOrder;
        
            $shopkeeper->current_month_orders=$currentMonthOrders;
        
            $shopkeeper->free_orders=$freeOrders;
        
            $shopkeeper->paid_orders=$paidOrders;
        
            $shopkeeper->billing_amount=$amount;
            $shopkeeper->invoice = $shopkeeper->invoices->first();
        
            return $shopkeeper;
        
        });

        return view('admin.shopkeepers.index', [
            'shopkeepers' => $shopkeepers,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()
            ->route('admin.shopkeepers.index')
            ->with('error', 'Shopkeeper creation is managed through app registration.');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()
            ->route('admin.shopkeepers.index')
            ->with('error', 'Shopkeeper creation is managed through app registration.');
    }
    public function show(User $shopkeeper): View
    {
        $this->ensureShopkeeper($shopkeeper);
    
        // total orders count (shopkeeper wise)
        $shopkeeper->loadCount([
            'shopkeeperShops as total_shops_count',
            'shopkeeperOrders as total_orders_count'
        ]);
    
        // related orders list
        $orders = $shopkeeper->shopkeeperOrders()
            ->latest('id')
            ->paginate(10);
    
        return view('admin.shopkeepers.show', [
            'shopkeeper' => $shopkeeper,
            'orders' => $orders,
        ]);
    }

    public function edit(User $shopkeeper): View
    {
        $this->ensureShopkeeper($shopkeeper);

        return view('admin.shopkeepers.edit', [
            'shopkeeper' => $shopkeeper,
            'shopCategories' => ShopCategory::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, User $shopkeeper): RedirectResponse
    {
        $this->ensureShopkeeper($shopkeeper);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'mobile')->ignore($shopkeeper->id),
            ],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($shopkeeper->id)],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'business_address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'shop_category_id' => ['nullable', 'integer', 'exists:shop_categories,id'],
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
        ]);

        try {
            DB::transaction(function () use ($shopkeeper, $validated): void {
                $shopkeeper->update([
                    'name' => $validated['name'],
                    'mobile' => $validated['mobile'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'shop_name' => $validated['shop_name'] ?? null,
                    'owner_name' => $validated['owner_name'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'business_address' => $validated['business_address'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'pincode' => $validated['pincode'] ?? null,
                    'shop_category_id' => $validated['shop_category_id'] ?? null,
                    'role' => User::ROLE_SHOPKEEPER,
                    'status' => $validated['status'],
                ]);
            });

            return redirect()
                ->route('admin.shopkeepers.show', $shopkeeper)
                ->with('success', 'Shopkeeper updated successfully.');
        } catch (Throwable) {
            return back()
                ->withInput()
                ->with('error', 'Unable to update shopkeeper right now. Please try again.');
        }
    }

    public function destroy(User $shopkeeper): RedirectResponse
    {
        $this->ensureShopkeeper($shopkeeper);

        try {
            $shopkeeper->delete();

            return redirect()
                ->route('admin.shopkeepers.index')
                ->with('success', 'Shopkeeper deleted successfully.');
        } catch (Throwable) {
            return redirect()
                ->route('admin.shopkeepers.index')
                ->with('error', 'Unable to delete shopkeeper right now.');
        }
    }

    public function updateStatus(Request $request, User $shopkeeper): RedirectResponse
    {
        $this->ensureShopkeeper($shopkeeper);

        $validated = $request->validate([
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
        ]);

        try {
            DB::transaction(function () use ($shopkeeper, $validated): void {
                $shopkeeper->update([
                    'status' => $validated['status'],
                    'role' => User::ROLE_SHOPKEEPER,
                ]);

                if ($validated['status'] === User::STATUS_INACTIVE) {
                    Shop::query()
                        ->where('shopkeeper_id', $shopkeeper->id)
                        ->update(['status' => Shop::STATUS_INACTIVE]);
                }
            });

            return back()->with('success', 'Shopkeeper status updated successfully.');
        } catch (Throwable) {
            return back()->with('error', 'Unable to update shopkeeper status right now.');
        }
    }

    private function applyShopkeeperScope(Builder $query): Builder
    {
        return $query->where(function (Builder $subQuery): void {
            $subQuery->where('role', User::ROLE_SHOPKEEPER);
        });
    }

    private function ensureShopkeeper(User $user): void
    {
        if (! $this->isShopkeeper($user)) {
            abort(404);
        }
    }

    private function isShopkeeper(User $user): bool
    {
        return $user->role === User::ROLE_SHOPKEEPER;
    }
    public function generateInvoice(User $shopkeeper)
    {
        $this->billingService->generate($shopkeeper);
    
        return back()->with(
            'success',
            'Invoice generated successfully.'
        );
    }
    public function invoice(User $shopkeeper, Invoice $invoice)
    {
        abort_if(
            $invoice->shopkeeper_id != $shopkeeper->id,
            404
        );
    
        $invoice->load([
            'items',
            'shopkeeper'
        ]);
    
        $invoiceHistory = Invoice::where(
                'shopkeeper_id',
                $shopkeeper->id
            )
            ->orderByDesc('billing_year')
            ->orderByDesc('billing_month')
            ->paginate(10);
    
        return view(
            'admin.shopkeepers.invoice',
            compact(
                'shopkeeper',
                'invoice',
                'invoiceHistory'
            )
        );
    }
    public function Monthlyinvoice(Invoice $invoice)
    {
        $invoice->load([
            'shopkeeper',
            'items'
        ]);
    
        return view(
            'admin.shopkeepers.monthly_invoice.invoice',
            [
                'shopkeeper' => $invoice->shopkeeper,
                'invoice' => $invoice
            ]
        );
    }
    public function downloadInvoice(Invoice $invoice)
    {
        $invoice->load([
            'shopkeeper',
            'items'
        ]);
    
        $shopkeeper = $invoice->shopkeeper;
    
        $directory = public_path('invoices');
    
        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }
    
        $fileName = $invoice->invoice_number . '.pdf';
        $filePath = $directory . '/' . $fileName;
    
        if (! File::exists($filePath)) {
    
            $pdf = Pdf::loadView(
                'admin.shopkeepers.monthly_invoice.invoice_pdf',
                [
                    'shopkeeper' => $shopkeeper,
                    'invoice'    => $invoice,
                ]
            )->setPaper('a4');
    
            $pdf->save($filePath);
    
            $invoice->update([
                'pdf_path' => 'invoices/' . $fileName,
            ]);
        }
    
        return response()->download($filePath, $fileName);
    }
}
