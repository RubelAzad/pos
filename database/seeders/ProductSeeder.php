<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\Category;
use App\Product;
use App\ProductVariation;
use App\TaxRate;
use App\Unit;
use App\User;
use App\Variation;
use App\VariationLocationDetails;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $business   = Business::first();
        $user       = User::first();

        if (! $business) {
            return;
        }

        $unit      = Unit::where('business_id', $business->id)->first();
        $tax       = TaxRate::where('business_id', $business->id)->where('amount', 15)->first()
                    ?? TaxRate::where('business_id', $business->id)->first();
        $category  = Category::where('business_id', $business->id)->where('category_type', 'product')->where('parent_id', 0)->first();
        $locations = BusinessLocation::where('business_id', $business->id)->get();

        if (! $unit) {
            $this->command->warn('No units found. Run UnitSeeder first.');
            return;
        }

        $products = [
            ['name' => 'Mobile Phone',        'sku' => 'MP-001', 'purchase_price' => 8000,  'sell_price' => 10000, 'qty' => 50],
            ['name' => 'Laptop',              'sku' => 'LP-001', 'purchase_price' => 45000, 'sell_price' => 55000, 'qty' => 20],
            ['name' => 'Wireless Headphone',  'sku' => 'WH-001', 'purchase_price' => 1500,  'sell_price' => 2000,  'qty' => 100],
            ['name' => 'USB Cable',           'sku' => 'UC-001', 'purchase_price' => 50,    'sell_price' => 100,   'qty' => 500],
            ['name' => 'Power Bank',          'sku' => 'PB-001', 'purchase_price' => 700,   'sell_price' => 1000,  'qty' => 80],
            ['name' => 'T-Shirt (Plain)',     'sku' => 'TS-001', 'purchase_price' => 150,   'sell_price' => 300,   'qty' => 200],
            ['name' => 'Jeans Pant',          'sku' => 'JP-001', 'purchase_price' => 600,   'sell_price' => 1200,  'qty' => 150],
            ['name' => 'Rice (1 Kg)',         'sku' => 'RC-001', 'purchase_price' => 60,    'sell_price' => 80,    'qty' => 1000],
            ['name' => 'Cooking Oil (1 Ltr)', 'sku' => 'CO-001', 'purchase_price' => 150,   'sell_price' => 180,   'qty' => 300],
            ['name' => 'Shampoo 200ml',       'sku' => 'SH-001', 'purchase_price' => 120,   'sell_price' => 180,   'qty' => 200],
        ];

        foreach ($products as $data) {
            $existing = Product::where('sku', $data['sku'])->where('business_id', $business->id)->first();
            if ($existing) {
                continue;
            }

            $product = Product::create([
                'name'            => $data['name'],
                'business_id'     => $business->id,
                'type'            => 'single',
                'unit_id'         => $unit->id,
                'brand_id'        => null,
                'category_id'     => $category?->id,
                'sub_category_id' => null,
                'tax'             => $tax?->id,
                'tax_type'        => 'exclusive',
                'enable_stock'    => 1,
                'alert_quantity'  => 10,
                'sku'             => $data['sku'],
                'barcode_type'    => 'C128',
                'created_by'      => $user->id,
            ]);

            // For single-type products, create a dummy product_variation
            $productVariation = ProductVariation::create([
                'name'       => 'DUMMY',
                'product_id' => $product->id,
                'is_dummy'   => 1,
            ]);

            $taxAmount = $tax ? ($data['sell_price'] * $tax->amount / 100) : 0;

            $variation = Variation::create([
                'name'                   => 'DUMMY',
                'product_id'             => $product->id,
                'product_variation_id'   => $productVariation->id,
                'sub_sku'                => $data['sku'],
                'default_purchase_price' => $data['purchase_price'],
                'dpp_inc_tax'            => $data['purchase_price'],
                'profit_percent'         => $business->default_profit_percent ?? 25,
                'default_sell_price'     => $data['sell_price'],
                'sell_price_inc_tax'     => $data['sell_price'] + $taxAmount,
            ]);

            foreach ($locations as $location) {
                DB::table('product_locations')->insertOrIgnore([
                    'product_id'  => $product->id,
                    'location_id' => $location->id,
                ]);

                VariationLocationDetails::firstOrCreate(
                    ['variation_id' => $variation->id, 'location_id' => $location->id],
                    [
                        'product_id'           => $product->id,
                        'product_variation_id' => $productVariation->id,
                        'qty_available'        => $data['qty'],
                    ]
                );
            }
        }
    }
}
