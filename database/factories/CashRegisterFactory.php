<?php

namespace Database\Factories;

use App\Business;
use App\BusinessLocation;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CashRegisterFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();
        $location = BusinessLocation::where('business_id', $business->id)->inRandomOrder()->first();
        $user     = User::first();

        return [
            'business_id'         => $business->id,
            'location_id'         => $location?->id,
            'user_id'             => $user->id,
            'status'              => 'close',
            'closing_amount'      => 0,
            'closing_note'        => null,
            'denominations'       => null,
        ];
    }
}
