<?php

namespace Database\Factories;

use App\BusinessLocation;
use App\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariationLocationDetailsFactory extends Factory
{
    public function definition()
    {
        $variation = Variation::inRandomOrder()->first();
        $location  = BusinessLocation::inRandomOrder()->first();

        return [
            'product_id'           => $variation?->product_id,
            'variation_id'         => $variation?->id,
            'product_variation_id' => $variation?->product_variation_id,
            'location_id'          => $location?->id,
            'qty_available'        => $this->faker->numberBetween(0, 500),
        ];
    }
}
