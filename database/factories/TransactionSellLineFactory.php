<?php

namespace Database\Factories;

use App\Product;
use App\Transaction;
use App\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionSellLineFactory extends Factory
{
    public function definition()
    {
        $transaction = Transaction::where('type', 'sell')->inRandomOrder()->first();
        $variation   = Variation::inRandomOrder()->first();
        $product     = $variation ? Product::find($variation->product_id) : Product::inRandomOrder()->first();

        $unitPrice = $variation?->default_sell_price ?? $this->faker->randomFloat(2, 50, 5000);
        $qty       = $this->faker->numberBetween(1, 10);
        $itemTax   = 0;

        return [
            'transaction_id'           => $transaction?->id,
            'product_id'               => $product?->id,
            'variation_id'             => $variation?->id,
            'quantity'                 => $qty,
            'unit_price'               => $unitPrice,
            'unit_price_before_discount' => $unitPrice,
            'unit_price_inc_tax'       => $unitPrice + $itemTax,
            'item_tax'                 => $itemTax,
            'tax_id'                   => null,
            'line_discount_type'       => 'fixed',
            'line_discount_amount'     => 0,
            'lot_no_line_id'           => null,
            'sub_unit_id'              => null,
        ];
    }
}
