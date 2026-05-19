<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariationTemplateFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id' => $business->id,
            'name'        => $this->faker->unique()->word(),
        ];
    }
}
