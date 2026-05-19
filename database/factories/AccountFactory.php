<?php

namespace Database\Factories;

use App\AccountType;
use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccountFactory extends Factory
{
    public function definition()
    {
        $business    = Business::first();
        $accountType = AccountType::where('business_id', $business->id)->inRandomOrder()->first();
        $user        = User::first();

        return [
            'business_id'     => $business->id,
            'name'            => $this->faker->words(2, true) . ' Account',
            'account_number'  => $this->faker->unique()->numerify('####'),
            'account_type_id' => $accountType?->id,
            'is_closed'       => 0,
            'created_by'      => $user->id,
            'note'            => null,
        ];
    }
}
