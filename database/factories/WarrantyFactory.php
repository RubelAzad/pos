<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class WarrantyFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'   => $business->id,
            'name'          => $this->faker->unique()->words(2, true) . ' Warranty',
            'duration'      => $this->faker->numberBetween(1, 24),
            'duration_type' => $this->faker->randomElement(['days', 'months', 'years']),
            'description'   => $this->faker->optional()->sentence(),
        ];
    }
}
