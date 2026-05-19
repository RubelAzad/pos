<?php

namespace Database\Seeders;

use App\Business;
use App\SellingPriceGroup;
use Illuminate\Database\Seeder;

class SellingPriceGroupSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $groups = [
            ['name' => 'Retail Price',     'description' => 'Standard retail pricing'],
            ['name' => 'Wholesale Price',  'description' => 'Bulk/wholesale pricing'],
            ['name' => 'VIP Price',        'description' => 'Special VIP member pricing'],
        ];

        foreach ($groups as $group) {
            SellingPriceGroup::firstOrCreate(
                ['name' => $group['name'], 'business_id' => $business->id],
                ['description' => $group['description'], 'is_active' => 1]
            );
        }
    }
}
