<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentAccountFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'  => $business->id,
            'name'         => $this->faker->unique()->words(2, true),
            'account_type' => $this->faker->randomElement(['cash', 'card', 'cheque', 'bank_transfer', 'other']),
            'note'         => $this->faker->optional()->sentence(),
        ];
    }
}
