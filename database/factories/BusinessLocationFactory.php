<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class BusinessLocationFactory extends Factory
{
    public function definition()
    {
        return [
            'business_id'    => Business::first()->id,
            'name'           => $this->faker->company() . ' Branch',
            'landmark'       => $this->faker->streetAddress(),
            'country'        => 'Bangladesh',
            'state'          => $this->faker->state(),
            'city'           => $this->faker->city(),
            'zip_code'       => substr($this->faker->postcode(), 0, 7),
            'mobile'         => $this->faker->phoneNumber(),
            'alternate_number' => null,
            'email'          => $this->faker->companyEmail(),
        ];
    }
}
