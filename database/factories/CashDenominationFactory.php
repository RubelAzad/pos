<?php

namespace Database\Factories;

use App\Business;
use App\CashRegister;
use Illuminate\Database\Eloquent\Factories\Factory;

class CashDenominationFactory extends Factory
{
    protected $model = \App\CashDenomination::class;

    public function definition()
    {
        $business  = Business::first();
        $register  = CashRegister::where('business_id', $business->id)->inRandomOrder()->first();

        return [
            'business_id' => $business->id,
            'amount'      => $this->faker->randomElement([1, 2, 5, 10, 20, 50, 100, 200, 500, 1000]),
            'total_count' => $this->faker->numberBetween(1, 50),
            'model_id'    => $register?->id,
            'model_type'  => 'App\\CashRegister',
        ];
    }
}
