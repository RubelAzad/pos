<?php

namespace Database\Factories;

use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    public function definition()
    {
        return [
            'business_id'           => Business::first()->id,
            'type'                  => 'customer',
            'supplier_business_name' => null,
            'name'                  => $this->faker->name(),
            'tax_number'            => null,
            'city'                  => $this->faker->city(),
            'state'                 => $this->faker->state(),
            'country'               => 'Bangladesh',
            'address_line_1'        => $this->faker->streetAddress(),
            'mobile'                => $this->faker->phoneNumber(),
            'landline'              => null,
            'alternate_number'      => null,
            'pay_term_number'       => null,
            'pay_term_type'         => null,
            'contact_status'        => 'active',
            'is_default'            => 0,
            'created_by'            => User::first()->id,
        ];
    }

    public function supplier()
    {
        return $this->state([
            'type'                  => 'supplier',
            'supplier_business_name' => $this->faker->company(),
        ]);
    }

    public function customer()
    {
        return $this->state(['type' => 'customer']);
    }
}
