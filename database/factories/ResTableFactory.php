<?php

namespace Database\Factories;

use App\Business;
use App\BusinessLocation;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResTableFactory extends Factory
{
    protected $model = \App\Restaurant\ResTable::class;

    public function definition()
    {
        $business = Business::first();
        $location = BusinessLocation::where('business_id', $business->id)->inRandomOrder()->first();
        $user     = User::first();

        return [
            'business_id' => $business->id,
            'location_id' => $location?->id,
            'name'        => 'Table ' . $this->faker->unique()->numberBetween(1, 50),
            'description' => $this->faker->optional()->words(3, true),
            'created_by'  => $user->id,
        ];
    }
}
