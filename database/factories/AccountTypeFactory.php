<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccountTypeFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'            => $business->id,
            'name'                   => $this->faker->unique()->words(2, true),
            'parent_account_type_id' => null,
        ];
    }
}
