<?php

namespace Database\Factories;

use App\SellingPriceGroup;
use App\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariationGroupPriceFactory extends Factory
{
    public function definition()
    {
        $variation  = Variation::inRandomOrder()->first();
        $priceGroup = SellingPriceGroup::inRandomOrder()->first();

        return [
            'variation_id'  => $variation?->id,
            'price_group_id' => $priceGroup?->id,
            'price_inc_tax'  => $this->faker->randomFloat(2, 100, 5000),
        ];
    }
}
