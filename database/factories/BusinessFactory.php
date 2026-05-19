<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BusinessFactory extends Factory
{
    public function definition()
    {
        $user = User::first();

        return [
            'name'                   => $this->faker->company(),
            'currency_id'            => 1,
            'start_date'             => $this->faker->dateTimeBetween('-2 years', '-1 year')->format('Y-m-d'),
            'tax_number_1'           => $this->faker->numerify('##########'),
            'tax_label_1'            => 'VAT',
            'default_profit_percent' => $this->faker->numberBetween(10, 40),
            'owner_id'               => $user->id,
            'time_zone'              => 'Asia/Dhaka',
            'fy_start_month'         => 1,
            'accounting_method'      => 'fifo',
            'sell_price_tax'         => 'includes',
            'default_sales_discount' => 0,
        ];
    }
}
