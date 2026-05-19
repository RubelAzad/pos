<?php

namespace Database\Factories;

use App\Product;
use App\VariationTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductVariationFactory extends Factory
{
    public function definition()
    {
        $product  = Product::inRandomOrder()->first();
        $template = VariationTemplate::inRandomOrder()->first();

        return [
            'product_id'             => $product?->id,
            'name'                   => $this->faker->word(),
            'variation_template_id'  => $template?->id,
            'is_dummy'               => 0,
        ];
    }
}
