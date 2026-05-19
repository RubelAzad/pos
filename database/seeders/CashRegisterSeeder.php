<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\CashRegister;
use App\User;
use Illuminate\Database\Seeder;

class CashRegisterSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();
        $user     = User::first();

        if (! $business) {
            return;
        }

        $locations = BusinessLocation::where('business_id', $business->id)->get();

        foreach ($locations as $location) {
            CashRegister::firstOrCreate(
                ['user_id' => $user->id, 'location_id' => $location->id],
                [
                    'business_id'    => $business->id,
                    'status'         => 'close',
                    'closing_amount' => 0,
                    'closing_note'   => null,
                    'denominations'  => null,
                ]
            );
        }
    }
}
