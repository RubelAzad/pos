<?php

namespace Database\Factories;

use App\Transaction;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionPaymentFactory extends Factory
{
    public function definition()
    {
        $transaction = Transaction::inRandomOrder()->first();
        $user        = User::first();

        return [
            'transaction_id'  => $transaction?->id,
            'amount'          => $this->faker->randomFloat(2, 100, 5000),
            'method'          => $this->faker->randomElement(['cash', 'card', 'cheque', 'bank_transfer']),
            'is_return'       => 0,
            'card_number'     => null,
            'card_holder_name' => null,
            'card_transaction_number' => null,
            'card_type'       => null,
            'card_month'      => null,
            'card_year'       => null,
            'card_security'   => null,
            'cheque_number'   => null,
            'bank_account_number' => null,
            'note'            => $this->faker->optional()->sentence(),
            'paid_on'         => $this->faker->dateTimeBetween('-3 months', 'now'),
            'created_by'      => $user->id,
            'payment_for'     => $transaction?->contact_id,
        ];
    }
}
