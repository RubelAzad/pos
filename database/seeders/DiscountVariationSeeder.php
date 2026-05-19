<?php

namespace Database\Seeders;

use App\Business;
use App\Discount;
use App\Variation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiscountVariationSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $discounts   = Discount::where('business_id', $business->id)->get();
        $variations  = Variation::whereHas('product', function ($q) use ($business) {
            $q->where('business_id', $business->id);
        })->take(5)->get();

        if ($discounts->isEmpty() || $variations->isEmpty()) {
            $this->command->warn('No discounts or variations found. Run DiscountSeeder and ProductSeeder first.');
            return;
        }

        foreach ($discounts as $discount) {
            foreach ($variations->take(2) as $variation) {
                DB::table('discount_variations')->updateOrInsert(
                    ['discount_id' => $discount->id, 'variation_id' => $variation->id]
                );
            }
        }
    }
}
