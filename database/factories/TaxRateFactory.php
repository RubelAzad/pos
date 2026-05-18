<?php

namespace Database\Factories;

use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaxRateFactory extends Factory
{
    public function definition()
    {
        return [
            'business_id'  => Business::first()->id,
            'name'         => 'Tax ' . $this->faker->unique()->numberBetween(1, 30) . '%',
            'amount'       => $this->faker->randomElement([0, 5, 10, 15, 20]),
            'is_tax_group' => 0,
            'created_by'   => User::first()->id,
        ];
    }
}
