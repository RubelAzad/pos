<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\Product;
use App\ProductRack;
use Illuminate\Database\Seeder;

class ProductRackSeeder extends Seeder
{
    public function run()
    {
        $business  = Business::first();

        if (! $business) {
            return;
        }

        $locations = BusinessLocation::where('business_id', $business->id)->get();
        $products  = Product::where('business_id', $business->id)->get();

        if ($products->isEmpty()) {
            $this->command->warn('No products found. Run ProductSeeder first.');
            return;
        }

        $rackLabels = ['R1-S1', 'R1-S2', 'R1-S3', 'R2-S1', 'R2-S2', 'R2-S3', 'R3-S1', 'R3-S2'];

        foreach ($locations as $location) {
            foreach ($products as $index => $product) {
                $rack = $rackLabels[$index % count($rackLabels)];

                ProductRack::firstOrCreate(
                    ['product_id' => $product->id, 'location_id' => $location->id],
                    [
                        'business_id' => $business->id,
                        'rack'        => $rack,
                    ]
                );
            }
        }
    }
}
