<?php

namespace Database\Factories;

use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BrandFactory extends Factory
{
    public function definition()
    {
        return [
            'business_id' => Business::first()->id,
            'name'        => $this->faker->unique()->company(),
            'description' => $this->faker->sentence(),
            'created_by'  => User::first()->id,
        ];
    }
}
