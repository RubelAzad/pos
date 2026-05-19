<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReferenceCountFactory extends Factory
{
    protected $model = \App\ReferenceCount::class;

    public function definition()
    {
        $business = Business::first();

        return [
            'business_id' => $business->id,
            'ref_type'    => $this->faker->randomElement(['sell', 'purchase', 'expense', 'stock_adjustment', 'contact']),
            'ref_count'   => $this->faker->numberBetween(1, 9999),
        ];
    }
}
