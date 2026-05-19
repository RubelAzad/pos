<?php

namespace Database\Factories;

use App\Product;
use App\Transaction;
use App\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseLineFactory extends Factory
{
    public function definition()
    {
        $transaction = Transaction::where('type', 'purchase')->inRandomOrder()->first();
        $variation   = Variation::inRandomOrder()->first();
        $product     = $variation ? Product::find($variation->product_id) : Product::inRandomOrder()->first();

        $purchasePrice = $variation?->default_purchase_price ?? $this->faker->randomFloat(2, 50, 5000);
        $qty           = $this->faker->numberBetween(1, 100);

        return [
            'transaction_id'        => $transaction?->id,
            'product_id'            => $product?->id,
            'variation_id'          => $variation?->id,
            'quantity'              => $qty,
            'purchase_price'        => $purchasePrice,
            'purchase_price_inc_tax' => $purchasePrice,
            'item_tax'              => 0,
            'tax_id'                => null,
            'quantity_sold'         => 0,
            'quantity_adjusted'     => 0,
            'quantity_returned'     => 0,
            'mfg_quantity_used'     => 0,
            'sub_unit_id'           => null,
            'mfg_date'              => null,
            'exp_date'              => null,
        ];
    }
}
