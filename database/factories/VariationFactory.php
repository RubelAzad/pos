<?php

namespace Database\Factories;

use App\Product;
use App\ProductVariation;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariationFactory extends Factory
{
    public function definition()
    {
        $product          = Product::inRandomOrder()->first();
        $productVariation = ProductVariation::where('product_id', $product?->id)->first();

        $purchasePrice = $this->faker->randomFloat(2, 100, 5000);
        $sellPrice     = round($purchasePrice * $this->faker->randomFloat(2, 1.1, 1.5), 2);

        return [
            'product_id'             => $product?->id,
            'product_variation_id'   => $productVariation?->id,
            'name'                   => $this->faker->word(),
            'sub_sku'                => strtoupper($this->faker->unique()->bothify('VAR-####')),
            'default_purchase_price' => $purchasePrice,
            'dpp_inc_tax'            => $purchasePrice,
            'profit_percent'         => $this->faker->randomFloat(2, 10, 40),
            'default_sell_price'     => $sellPrice,
            'sell_price_inc_tax'     => $sellPrice,
        ];
    }
}
