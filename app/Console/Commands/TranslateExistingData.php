<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\GoogleTranslateService;

class TranslateExistingData extends Command
{
    protected $signature = 'translate:existing';

    protected $description = 'Translate all existing English data into Hindi';

    protected $translate;

    public function __construct(GoogleTranslateService $translate)
    {
        parent::__construct();

        $this->translate = $translate;
    }

    public function handle()
    {

        $tables = [

            // table
            'basic_pages' => [

                'title' => 'title_hi',
                'content' => 'content_hi',
                'meta_title' => 'meta_title_hi',
                'meta_description' => 'meta_description_hi',
                'status' => 'status_hi',

            ],

            'contact_requests' => [

                'city' => 'city_hi',

            ],

            'orders' => [

                'order_name' => 'order_name_hi',
                'delivery_address' => 'delivery_address_hi',
                'status' => 'status_hi',
                'payment_status' => 'payment_status_hi',
                'payment_method' => 'payment_method_hi',

            ],

            'products' => [

                'name' => 'name_hi',
                'product_name' => 'product_name_hi',
                'description' => 'description_hi',
                'status' => 'status_hi',

            ],

            'product_categories' => [

                'name' => 'name_hi',
                'slug' => 'slug_hi',

            ],

            'shop_categories' => [

                'name' => 'name_hi',
                'slug' => 'slug_hi',
                'status' => 'status_hi',

            ],

            'users' => [

                'name' => 'name_hi',
                'role' => 'role_hi',
                'status' => 'status_hi',
                'address' => 'address_hi',
                'city' => 'city_hi',
                'shop_name' => 'shop_name_hi',
                'owner_name' => 'owner_name_hi',
                'business_address' => 'business_address_hi',

            ],

        ];

        foreach ($tables as $table => $columns) {

            $this->info("Processing {$table}");

            DB::table($table)
                ->orderBy('id')
                ->chunk(20, function ($rows) use ($table, $columns) {

                    foreach ($rows as $row) {

                        $update = [];

                        foreach ($columns as $english => $hindi) {

                            if (
                                !empty($row->$english) &&
                                empty($row->$hindi)
                            ) {

                                $update[$hindi] = $this->translate
                                    ->translate($row->$english, 'hi');

                                sleep(1);

                            }

                        }

                        if (!empty($update)) {

                            DB::table($table)
                                ->where('id', $row->id)
                                ->update($update);

                            $this->info("Updated ID {$row->id}");

                        }

                    }

                });

        }

        $this->info('Completed Successfully.');
    }
}