<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Rice',
            'Pulses',
            'Flour',
            'Oil',
            'Snacks',
            'Beverages',
            'Cleaning Supplies',
        ];

        foreach ($categories as $name) {
            ProductCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'shop_id' => null,
                    'name' => $name,
                    'status' => ProductCategory::STATUS_ACTIVE,
                ]
            );
        }
    }
}
