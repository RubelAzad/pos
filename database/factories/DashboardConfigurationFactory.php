<?php

namespace Database\Factories;

use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DashboardConfigurationFactory extends Factory
{
    protected $model = \App\DashboardConfiguration::class;

    public function definition()
    {
        $business = Business::first();
        $user     = User::first();

        return [
            'business_id'   => $business->id,
            'created_by'    => $user->id,
            'name'          => $this->faker->words(2, true) . ' Dashboard',
            'color'         => $this->faker->hexColor(),
            'configuration' => null,
        ];
    }
}
