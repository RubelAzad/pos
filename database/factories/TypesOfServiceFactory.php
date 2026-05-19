<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class TypesOfServiceFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'          => $business->id,
            'name'                 => $this->faker->unique()->words(2, true),
            'description'          => $this->faker->optional()->sentence(),
            'packing_charge'       => $this->faker->optional()->randomFloat(2, 10, 200),
            'packing_charge_type'  => $this->faker->randomElement(['fixed', 'percent']),
            'enable_custom_fields' => 0,
            'location_price_group' => null,
        ];
    }
}
