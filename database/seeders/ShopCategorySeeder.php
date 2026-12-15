<?php

namespace Database\Seeders;

use App\Models\ShopCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Grocery',
            'Medical Store',
            'Electronics',
            'Fashion',
            'Hardware',
            'Bakery',
            'Stationery',
        ];

        foreach ($categories as $name) {
            ShopCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'status' => ShopCategory::STATUS_ACTIVE_TEXT,
                    'is_active' => true,
                ]
            );
        }
    }
}
