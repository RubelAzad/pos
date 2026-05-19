<?php

namespace Database\Factories;

use App\Product;
use App\Transaction;
use App\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockAdjustmentLineFactory extends Factory
{
    public function definition()
    {
        $transaction = Transaction::where('type', 'stock_adjustment')->inRandomOrder()->first();
        $variation   = Variation::inRandomOrder()->first();
        $product     = $variation ? Product::find($variation->product_id) : Product::inRandomOrder()->first();

        return [
            'transaction_id' => $transaction?->id,
            'product_id'     => $product?->id,
            'variation_id'   => $variation?->id,
            'quantity'       => $this->faker->numberBetween(1, 50),
            'unit_price'     => $this->faker->randomFloat(2, 50, 5000),
        ];
    }
}
