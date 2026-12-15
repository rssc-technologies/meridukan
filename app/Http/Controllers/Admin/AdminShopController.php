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
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AdminShopController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $verificationStatus = trim((string) $request->query('verification_status', ''));
        $shopCategoryId = (int) $request->query('shop_category_id', 0);

        if (! in_array($status, [Shop::STATUS_ACTIVE, Shop::STATUS_INACTIVE], true)) {
            $status = '';
        }

        if (! in_array($verificationStatus, [Shop::VERIFICATION_PENDING, Shop::VERIFICATION_APPROVED, Shop::VERIFICATION_REJECTED], true)) {
            $verificationStatus = '';
        }

        if ($shopCategoryId < 1) {
            $shopCategoryId = 0;
        }

        $shops = Shop::query()
            ->with([
                'shopkeeper:id,name,mobile,email',
                'shopCategory:id,name',
            ])
            ->withCount(['products', 'orders'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('shop_name', 'like', '%'.$search.'%')
                        ->orWhere('owner_name', 'like', '%'.$search.'%')
                        ->orWhere('mobile', 'like', '%'.$search.'%')
                        ->orWhere('city', 'like', '%'.$search.'%')
                        ->orWhereHas('shopkeeper', function (Builder $shopkeeperQuery) use ($search): void {
                            $shopkeeperQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('mobile', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($status !== '', fn (Builder $query): Builder => $query->where('status', $status))
            ->when($verificationStatus !== '', fn (Builder $query): Builder => $query->where('verification_status', $verificationStatus))
            ->when($shopCategoryId > 0, fn (Builder $query): Builder => $query->where('shop_category_id', $shopCategoryId))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.shops.index', [
            'shops' => $shops,
            'shopCategories' => ShopCategory::query()->orderBy('name')->get(['id', 'name']),
            'search' => $search,
            'status' => $status,
            'verificationStatus' => $verificationStatus,
            'shopCategoryId' => $shopCategoryId,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()
            ->route('admin.shops.index')
            ->with('error', 'Shop creation is managed from the shopkeeper app flow.');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()
            ->route('admin.shops.index')
            ->with('error', 'Shop creation is managed from the shopkeeper app flow.');
    }

    public function show(Shop $shop): View
    {
        $shop->load([
            'shopkeeper:id,name,mobile,email,city,address',
            'shopCategory:id,name',
        ])->loadCount(['products', 'orders', 'parchiRequests', 'quotations']);

        $latestProducts = $shop->products()
            ->latest('id')
            ->limit(10)
            ->get(['id', 'name', 'product_name', 'price', 'product_price', 'status', 'created_at']);

        $latestOrders = $shop->orders()
            ->with('customer:id,name,mobile')
            ->latest('id')
            ->limit(10)
            ->get(['id', 'order_no', 'order_number', 'customer_id', 'total_amount', 'payment_status', 'status', 'created_at']);

        return view('admin.shops.show', [
            'shop' => $shop,
            'latestProducts' => $latestProducts,
            'latestOrders' => $latestOrders,
        ]);
    }

    public function edit(Shop $shop): View
    {
        return view('admin.shops.edit', [
            'shop' => $shop,
            'shopCategories' => ShopCategory::query()->orderBy('name')->get(['id', 'name']),
            'shopkeepers' => User::query()
                ->where(function (Builder $query): void {
                    $query->where('role', User::ROLE_SHOPKEEPER);
                })
                ->orderBy('name')
                ->get(['id', 'name', 'mobile']),
        ]);
    }

    public function update(Request $request, Shop $shop): RedirectResponse
    {
        $validated = $request->validate([
            'shopkeeper_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    return $query->where(function ($subQuery): void {
                        $subQuery->where('role', User::ROLE_SHOPKEEPER);
                    });
                }),
            ],
            'shop_category_id' => ['nullable', 'integer', 'exists:shop_categories,id'],
            'shop_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'mobile' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'opening_time' => ['nullable', 'date_format:H:i'],
            'closing_time' => ['nullable', 'date_format:H:i'],
            'status' => ['required', Rule::in([Shop::STATUS_ACTIVE, Shop::STATUS_INACTIVE])],
            'verification_status' => ['required', Rule::in([Shop::VERIFICATION_PENDING, Shop::VERIFICATION_APPROVED, Shop::VERIFICATION_REJECTED])],
            'shop_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = $shop->shop_image;
        $newImage = $oldImage;

        if ($request->hasFile('shop_image')) {
            $newImage = $request->file('shop_image')->store('shops', 'public');
        }

        try {
            DB::transaction(function () use ($shop, $validated, $newImage): void {
                $shop->update([
                    'shopkeeper_id' => (int) $validated['shopkeeper_id'],
                    'shop_category_id' => $validated['shop_category_id'] ?? null,
                    'shop_name' => $validated['shop_name'],
                    'owner_name' => $validated['owner_name'] ?? null,
                    'mobile' => $validated['mobile'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'address' => $validated['address'],
                    'city' => $validated['city'] ?? null,
                    'pincode' => $validated['pincode'] ?? null,
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'opening_time' => $validated['opening_time'] ?? null,
                    'closing_time' => $validated['closing_time'] ?? null,
                    'status' => $validated['status'],
                    'verification_status' => $validated['verification_status'],
                    'shop_image' => $newImage,
                ]);
            });

            if ($request->hasFile('shop_image') && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            return redirect()
                ->route('admin.shops.show', $shop)
                ->with('success', 'Shop updated successfully.');
        } catch (Throwable) {
            if ($request->hasFile('shop_image') && $newImage && $newImage !== $oldImage) {
                Storage::disk('public')->delete($newImage);
            }

            return back()
                ->withInput()
                ->with('error', 'Unable to update shop right now. Please try again.');
        }
    }

    public function destroy(Shop $shop): RedirectResponse
    {
        try {
            $shop->delete();

            return redirect()
                ->route('admin.shops.index')
                ->with('success', 'Shop deleted successfully.');
        } catch (Throwable) {
            return redirect()
                ->route('admin.shops.index')
                ->with('error', 'Unable to delete shop right now.');
        }
    }

    public function updateStatus(Request $request, Shop $shop): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([Shop::STATUS_ACTIVE, Shop::STATUS_INACTIVE])],
        ]);

        try {
            $shop->update([
                'status' => $validated['status'],
            ]);

            return back()->with('success', 'Shop status updated successfully.');
        } catch (Throwable) {
            return back()->with('error', 'Unable to update shop status right now.');
        }
    }

    public function updateVerification(Request $request, Shop $shop): RedirectResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', Rule::in([Shop::VERIFICATION_PENDING, Shop::VERIFICATION_APPROVED, Shop::VERIFICATION_REJECTED])],
        ]);

        try {
            $shop->update([
                'verification_status' => $validated['verification_status'],
            ]);

            return back()->with('success', 'Shop verification updated successfully.');
        } catch (Throwable) {
            return back()->with('error', 'Unable to update shop verification right now.');
        }
    }
}
