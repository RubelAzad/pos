<?php

namespace Database\Seeders;

use App\Business;
use App\TypesOfService;
use Illuminate\Database\Seeder;

class TypesOfServiceSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $services = [
            ['name' => 'Dine In',   'packing_charge' => 0,  'packing_charge_type' => 'fixed'],
            ['name' => 'Take Away', 'packing_charge' => 20, 'packing_charge_type' => 'fixed'],
            ['name' => 'Delivery',  'packing_charge' => 50, 'packing_charge_type' => 'fixed'],
            ['name' => 'Online',    'packing_charge' => 5,  'packing_charge_type' => 'percent'],
        ];

        foreach ($services as $service) {
            TypesOfService::firstOrCreate(
                ['name' => $service['name'], 'business_id' => $business->id],
                [
                    'packing_charge'       => $service['packing_charge'],
                    'packing_charge_type'  => $service['packing_charge_type'],
                    'enable_custom_fields' => 0,
                    'location_price_group' => null,
                    'description'          => null,
                ]
            );
        }
    }
}
