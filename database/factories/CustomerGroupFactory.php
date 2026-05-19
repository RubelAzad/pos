<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerGroupFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'      => $business->id,
            'name'             => $this->faker->unique()->words(2, true),
            'amount'           => $this->faker->randomFloat(2, 0, 20),
            'price_calculation_type' => $this->faker->randomElement(['percentage', 'fixed']),
            'selling_price_group_id' => null,
        ];
    }
}
