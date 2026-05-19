<?php

namespace Database\Factories;

use App\Business;
use App\CashRegister;
use Illuminate\Database\Eloquent\Factories\Factory;

class CashRegisterTransactionFactory extends Factory
{
    protected $model = \App\CashRegisterTransaction::class;

    public function definition()
    {
        $business  = Business::first();
        $register  = CashRegister::where('business_id', $business->id)->inRandomOrder()->first();

        return [
            'cash_register_id' => $register?->id,
            'amount'           => $this->faker->randomFloat(2, 100, 5000),
            'pay_method'       => $this->faker->randomElement(['cash', 'card', 'cheque', 'bank_transfer', 'other']),
            'type'             => $this->faker->randomElement(['debit', 'credit']),
            'transaction_type' => $this->faker->randomElement(['initial', 'sell', 'transfer', 'refund']),
            'transaction_id'   => null,
        ];
    }
}
