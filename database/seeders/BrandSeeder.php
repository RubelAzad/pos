<?php

namespace Database\Seeders;

use App\Brands;
use App\Business;
use App\User;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $business   = Business::first();
        $created_by = User::first()->id;

        if (! $business) {
            return;
        }

        $brands = [
            ['name' => 'Samsung',    'description' => 'Electronics brand'],
            ['name' => 'Apple',      'description' => 'Technology products'],
            ['name' => 'Sony',       'description' => 'Electronics & entertainment'],
            ['name' => 'Nike',       'description' => 'Sports & apparel'],
            ['name' => 'Adidas',     'description' => 'Sports clothing & shoes'],
            ['name' => 'Unilever',   'description' => 'Consumer goods'],
            ['name' => 'Nestle',     'description' => 'Food & beverage'],
            ['name' => 'Generic',    'description' => 'Generic / unbranded products'],
        ];

        foreach ($brands as $brand) {
            Brands::firstOrCreate(
                ['name' => $brand['name'], 'business_id' => $business->id],
                ['description' => $brand['description'], 'created_by' => $created_by]
            );
        }
    }
}
