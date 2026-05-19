<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrinterFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id'        => $business->id,
            'name'               => $this->faker->words(2, true) . ' Printer',
            'connection_type'    => $this->faker->randomElement(['network', 'windows', 'linux']),
            'capability_profile' => 'default',
            'char_per_line'      => 42,
            'ip_address'         => $this->faker->localIpv4(),
            'port'               => 9100,
            'path'               => null,
        ];
    }
}
