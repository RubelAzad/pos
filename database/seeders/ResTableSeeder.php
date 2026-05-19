<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\Restaurant\ResTable;
use App\User;
use Illuminate\Database\Seeder;

class ResTableSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();
        $user     = User::first();

        if (! $business) {
            return;
        }

        $locations = BusinessLocation::where('business_id', $business->id)->get();

        $tableNames = [
            'Table 1', 'Table 2', 'Table 3', 'Table 4', 'Table 5',
            'Table 6', 'Table 7', 'Table 8', 'VIP Room', 'Private Booth',
        ];

        foreach ($locations as $location) {
            foreach ($tableNames as $name) {
                ResTable::firstOrCreate(
                    ['name' => $name, 'business_id' => $business->id, 'location_id' => $location->id],
                    [
                        'description' => null,
                        'created_by'  => $user->id,
                    ]
                );
            }
        }
    }
}
