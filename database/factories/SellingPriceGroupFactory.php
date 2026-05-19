<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class SellingPriceGroupFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id' => $business->id,
            'name'        => $this->faker->unique()->words(2, true) . ' Price',
            'description' => $this->faker->optional()->sentence(),
            'is_active'   => 1,
        ];
    }
}
