<?php

namespace Database\Seeders;

use App\Business;
use App\Warranty;
use Illuminate\Database\Seeder;

class WarrantySeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $warranties = [
            ['name' => 'No Warranty',       'duration' => 0,  'duration_type' => 'days'],
            ['name' => '3 Months Warranty', 'duration' => 3,  'duration_type' => 'months'],
            ['name' => '6 Months Warranty', 'duration' => 6,  'duration_type' => 'months'],
            ['name' => '1 Year Warranty',   'duration' => 1,  'duration_type' => 'years'],
            ['name' => '2 Years Warranty',  'duration' => 2,  'duration_type' => 'years'],
            ['name' => '3 Years Warranty',  'duration' => 3,  'duration_type' => 'years'],
        ];

        foreach ($warranties as $warranty) {
            Warranty::firstOrCreate(
                ['name' => $warranty['name'], 'business_id' => $business->id],
                ['duration' => $warranty['duration'], 'duration_type' => $warranty['duration_type']]
            );
        }
    }
}
