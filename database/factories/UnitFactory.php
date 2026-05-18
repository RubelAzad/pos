<?php

namespace Database\Factories;

use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnitFactory extends Factory
{
    public function definition()
    {
        $units = [
            ['actual_name' => 'Piece',    'short_name' => 'Pcs',  'allow_decimal' => 0],
            ['actual_name' => 'Kilogram', 'short_name' => 'Kg',   'allow_decimal' => 1],
            ['actual_name' => 'Liter',    'short_name' => 'Ltr',  'allow_decimal' => 1],
            ['actual_name' => 'Box',      'short_name' => 'Box',  'allow_decimal' => 0],
            ['actual_name' => 'Dozen',    'short_name' => 'Dz',   'allow_decimal' => 0],
            ['actual_name' => 'Meter',    'short_name' => 'Mtr',  'allow_decimal' => 1],
        ];

        $unit = $this->faker->randomElement($units);

        return [
            'business_id'   => Business::first()->id,
            'actual_name'   => $unit['actual_name'],
            'short_name'    => $unit['short_name'],
            'allow_decimal' => $unit['allow_decimal'],
            'created_by'    => User::first()->id,
        ];
    }
}
