<?php

namespace Database\Factories;

use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\TaxRate;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();
        $user     = User::first();
        $location = BusinessLocation::where('business_id', $business->id)->inRandomOrder()->first();
        $contact  = Contact::where('business_id', $business->id)->inRandomOrder()->first();

        return [
            'business_id'      => $business->id,
            'location_id'      => $location?->id,
            'type'             => 'sell',
            'status'           => 'final',
            'payment_status'   => 'paid',
            'contact_id'       => $contact?->id,
            'invoice_no'       => strtoupper($this->faker->unique()->bothify('INV-####')),
            'transaction_date' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'total_before_tax' => $this->faker->randomFloat(2, 100, 10000),
            'tax_id'           => null,
            'tax_amount'       => 0,
            'discount_type'    => 'fixed',
            'discount_amount'  => 0,
            'final_total'      => $this->faker->randomFloat(2, 100, 10000),
            'created_by'       => $user->id,
            'is_direct_sale'   => 0,
        ];
    }

    public function purchase()
    {
        return $this->state([
            'type'     => 'purchase',
            'status'   => 'received',
            'invoice_no' => strtoupper($this->faker->unique()->bothify('PO-####')),
        ]);
    }

    public function sell()
    {
        return $this->state([
            'type'   => 'sell',
            'status' => 'final',
        ]);
    }

    public function expense()
    {
        return $this->state([
            'type'   => 'expense',
            'status' => 'final',
        ]);
    }
}
