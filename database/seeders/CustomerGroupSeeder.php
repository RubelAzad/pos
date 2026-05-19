<?php

namespace Database\Seeders;

use App\Business;
use App\CustomerGroup;
use Illuminate\Database\Seeder;

class CustomerGroupSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $groups = [
            ['name' => 'Regular Customer',  'amount' => 0,  'price_calculation_type' => 'percentage'],
            ['name' => 'Silver Customer',   'amount' => 3,  'price_calculation_type' => 'percentage'],
            ['name' => 'Gold Customer',     'amount' => 5,  'price_calculation_type' => 'percentage'],
            ['name' => 'Platinum Customer', 'amount' => 10, 'price_calculation_type' => 'percentage'],
            ['name' => 'Wholesale',         'amount' => 15, 'price_calculation_type' => 'percentage'],
        ];

        foreach ($groups as $group) {
            CustomerGroup::firstOrCreate(
                ['name' => $group['name'], 'business_id' => $business->id],
                [
                    'amount'                 => $group['amount'],
                    'price_calculation_type' => $group['price_calculation_type'],
                    'selling_price_group_id' => null,
                ]
            );
        }
    }
}
