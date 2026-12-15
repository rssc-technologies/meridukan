<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use App\Models\ShopCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MarketplaceCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shopCategories = [
            'Grocery',
            'Fruits & Vegetables',
            'Dairy',
            'Bakery',
            'Medical Store',
            'Stationery',
        ];

        foreach ($shopCategories as $name) {
            ShopCategory::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'status' => ShopCategory::STATUS_ACTIVE_TEXT,
                    'is_active' => true,
                ]
            );
        }

        $productCategories = [
            'Rice',
            'Pulses',
            'Flour',
            'Edible Oils',
            'Spices',
            'Dairy Products',
            'Snacks',
            'Beverages',
            'Cleaning Essentials',
        ];

        foreach ($productCategories as $name) {
            ProductCategory::query()->updateOrCreate(
                [
                    'slug' => Str::slug($name),
                ],
                [
                    'shop_id' => null,
                    'name' => $name,
                    'status' => ProductCategory::STATUS_ACTIVE,
                ]
            );
        }
    }
}
