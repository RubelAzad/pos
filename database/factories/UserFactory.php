<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition()
    {
        return [
            'surname'        => $this->faker->title(),
            'first_name'     => $this->faker->firstName(),
            'last_name'      => $this->faker->lastName(),
            'username'       => $this->faker->unique()->userName(),
            'email'          => $this->faker->unique()->safeEmail(),
            'password'       => Hash::make('password'),
            'user_type'      => 'user',
            'language'       => 'en',
            'remember_token' => Str::random(10),
        ];
    }
}
