<?php

namespace Database\Factories;

use App\Business;
use App\BusinessLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

class DiscountFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();
        $location = BusinessLocation::where('business_id', $business->id)->inRandomOrder()->first();

        $startsAt = $this->faker->dateTimeBetween('now', '+7 days');
        $endsAt   = $this->faker->dateTimeBetween('+8 days', '+30 days');

        return [
            'business_id'     => $business->id,
            'name'            => $this->faker->words(2, true) . ' Discount',
            'discount_type'   => $this->faker->randomElement(['fixed', 'percentage']),
            'discount_amount' => $this->faker->randomFloat(2, 5, 30),
            'location_id'     => $location?->id,
            'brand_id'        => null,
            'category_id'     => null,
            'priority'        => $this->faker->numberBetween(1, 10),
            'starts_at'       => $startsAt,
            'ends_at'         => $endsAt,
            'is_active'       => 1,
            'applicable_in_cg' => 0,
            'spg'             => null,
        ];
    }
}
