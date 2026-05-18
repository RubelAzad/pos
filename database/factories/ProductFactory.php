<?php

namespace Database\Factories;

use App\Business;
use App\TaxRate;
use App\Unit;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();
        $user     = User::first();
        $unit     = Unit::where('business_id', $business->id)->inRandomOrder()->first();
        $tax      = TaxRate::where('business_id', $business->id)->inRandomOrder()->first();

        return [
            'name'            => $this->faker->words(3, true),
            'business_id'     => $business->id,
            'type'            => 'single',
            'unit_id'         => $unit?->id ?? 1,
            'brand_id'        => null,
            'category_id'     => null,
            'sub_category_id' => null,
            'tax'             => $tax?->id,
            'tax_type'        => 'exclusive',
            'enable_stock'    => 1,
            'alert_quantity'  => 5,
            'sku'             => strtoupper($this->faker->unique()->bothify('SKU-####')),
            'barcode_type'    => 'C128',
            'created_by'      => $user->id,
        ];
    }
}
