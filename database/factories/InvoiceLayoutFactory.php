<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceLayoutFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'    => $business->id,
            'name'           => $this->faker->words(2, true) . ' Layout',
            'header_text'    => null,
            'footer_text'    => null,
            'show_logo'      => 1,
            'show_address'   => 1,
            'show_customer'  => 1,
            'is_default'     => 0,
        ];
    }
}
