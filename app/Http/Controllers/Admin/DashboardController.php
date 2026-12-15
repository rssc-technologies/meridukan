<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ShopCategory;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'totalCustomers' => User::where('role', 'customer')->count(),
                'totalShopkeepers' => User::where('role', 'shopkeeper')->count(),
                'totalOrders' => $this->safeCount(Order::class, 'orders'),
                'totalCategories' => $this->safeCount(ShopCategory::class, 'product_categories'),
            ],
        ]);
    }

    public function users(): View
    {
        return $this->moduleView('Users', 'bx-user');
    }

    public function products(): View
    {
        return $this->moduleView('Products', 'bx-box');
    }

    public function orders(): View
    {
        return $this->moduleView('Orders', 'bx-cart-alt');
    }

    public function categories(): View
    {
        return $this->moduleView('Categories', 'bx-category');
    }

    public function settings(): View
    {
        return $this->moduleView('Settings', 'bx-cog');
    }

    private function moduleView(string $title, string $icon): View
    {
        return view('admin.pages.module', [
            'title' => $title,
            'icon' => $icon,
        ]);
    }

    private function safeCount(string $modelClass, string $table): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        try {
            return $modelClass::query()->count();
        } catch (Throwable) {
            return 0;
        }
    }
}
