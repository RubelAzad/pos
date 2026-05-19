<?php

namespace Database\Factories;

use App\Account;
use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccountTransactionFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();
        $account  = Account::where('business_id', $business->id)->inRandomOrder()->first();
        $user     = User::first();

        return [
            'account_id'             => $account?->id,
            'type'                   => $this->faker->randomElement(['debit', 'credit']),
            'sub_type'               => $this->faker->optional()->randomElement(['opening_balance', 'fund_transfer', 'deposit']),
            'amount'                 => $this->faker->randomFloat(2, 100, 50000),
            'reff_no'                => $this->faker->optional()->bothify('REF-####'),
            'operation_date'         => $this->faker->dateTimeBetween('-6 months', 'now'),
            'transaction_id'         => null,
            'transaction_payment_id' => null,
            'transfer_transaction_id' => null,
            'note'                   => $this->faker->optional()->sentence(),
            'created_by'             => $user->id,
        ];
    }
}
