<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceSchemeFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'      => $business->id,
            'name'             => $this->faker->words(2, true) . ' Scheme',
            'scheme_type'      => 'purchase',
            'prefix'           => strtoupper($this->faker->bothify('??')),
            'start_number'     => 1,
            'invoice_count'    => 0,
            'total_digits'     => 4,
            'is_default'       => 0,
        ];
    }
}
