<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ShopkeeperBillingSetting;
// use App\Models\ShopkeeperUsage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopkeeperBillingController extends Controller
{
    public function index(Request $request): View
    {
        $shopkeepers = User::where('role', User::ROLE_SHOPKEEPER)
            ->withCount(['shopkeeperOrders', 'shopkeeperShops'])
            ->latest()
            ->paginate(10);

        return view('admin.shopkeepers.billing.index', compact('shopkeepers'));
    }

    public function show(User $shopkeeper): View
    {
        $billing = ShopkeeperBillingSetting::firstOrCreate(
            ['shopkeeper_id' => $shopkeeper->id],
            ['free_orders' => 100, 'price_per_order' => 10]
        );

        // $usage = ShopkeeperUsage::firstOrCreate(
        //     ['shopkeeper_id' => $shopkeeper->id],
        //     ['total_orders' => 0, 'charged_orders' => 0, 'total_amount' => 0]
        // );

        $totalOrders = $shopkeeper->shopkeeperOrders()->count();

        $chargedOrders = max(0, $totalOrders - $billing->free_orders);

        $amount = $chargedOrders * $billing->price_per_order;

        return view('admin.shopkeepers.billing.show', compact(
            'shopkeeper',
            'billing',
            'totalOrders',
            'chargedOrders',
            'amount'
        ));
    }

    public function update(Request $request, User $shopkeeper)
    {
        $request->validate([
            'free_orders' => 'required|integer',
            'price_per_order' => 'required|numeric',
        ]);

        ShopkeeperBillingSetting::updateOrCreate(
            ['shopkeeper_id' => $shopkeeper->id],
            [
                'free_orders' => $request->free_orders,
                'price_per_order' => $request->price_per_order,
            ]
        );

        return back()->with('success', 'Billing settings updated successfully');
    }
}