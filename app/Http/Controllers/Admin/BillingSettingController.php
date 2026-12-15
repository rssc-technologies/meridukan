<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BillingSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BillingSettingController extends Controller
{
    public function index(): View
    {
        $billing = BillingSetting::find(1);

        return view(
            'admin.shopkeepers.billing.subscription',
            compact('billing')
        );
    }

    // public function store(Request $request): RedirectResponse
    // {

    //     $validated = $request->validate([

    //         'free_orders_per_month' => [
    //             'required',
    //             'integer',
    //             'min:0'
    //         ],

    //         'price_per_extra_order' => [
    //             'required',
    //             'numeric',
    //             'min:0'
    //         ],

    //     ]);

    //     BillingSetting::create([

    //         'free_orders_per_month'
    //             => $validated['free_orders_per_month'],

    //         'price_per_extra_order'
    //             => $validated['price_per_extra_order'],

    //         'effective_from'
    //             => now()->toDateString(),

    //     ]);

    //     return redirect()
    //         ->back()
    //         ->with('success','Subscription saved successfully.');
    // }
    public function store(Request $request)
    {
        $validated = $request->validate([
    
            'free_orders_per_month' => 'required|integer|min:0',
    
            'price_per_extra_order' => 'required|numeric|min:0',
    
        ]);
    
        BillingSetting::updateOrCreate(
    
            ['id' => 1],
    
            [
    
                'free_orders_per_month'
                    => $validated['free_orders_per_month'],
    
                'price_per_extra_order'
                    => $validated['price_per_extra_order'],
    
                'effective_from'
                    => now()->toDateString(),
    
            ]
    
        );
    
        return back()->with(
            'success',
            'Subscription updated successfully.'
        );
    }
}