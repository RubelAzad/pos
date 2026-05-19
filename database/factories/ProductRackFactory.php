<?php

namespace Database\Factories;

use App\Business;
use App\BusinessLocation;
use App\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductRackFactory extends Factory
{
    protected $model = \App\ProductRack::class;

    public function definition()
    {
        $business = Business::first();
        $location = BusinessLocation::where('business_id', $business->id)->inRandomOrder()->first();
        $product  = Product::where('business_id', $business->id)->inRandomOrder()->first();

        return [
            'business_id' => $business->id,
            'location_id' => $location?->id,
            'product_id'  => $product?->id,
            'rack'        => strtoupper($this->faker->bothify('R#-S#-B#')),
        ];
    }
}
