<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\Discount;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $location = BusinessLocation::where('business_id', $business->id)->first();

        $discounts = [
            [
                'name'            => 'Eid Special Discount',
                'discount_type'   => 'percentage',
                'discount_amount' => 10,
                'priority'        => 1,
                'starts_at'       => now()->addDays(1),
                'ends_at'         => now()->addDays(15),
            ],
            [
                'name'            => 'Clearance Sale',
                'discount_type'   => 'percentage',
                'discount_amount' => 20,
                'priority'        => 2,
                'starts_at'       => now()->addDays(16),
                'ends_at'         => now()->addDays(30),
            ],
            [
                'name'            => 'Flat 50 Taka Off',
                'discount_type'   => 'fixed',
                'discount_amount' => 50,
                'priority'        => 3,
                'starts_at'       => now()->addDays(1),
                'ends_at'         => now()->addDays(10),
            ],
        ];

        foreach ($discounts as $discount) {
            Discount::firstOrCreate(
                ['name' => $discount['name'], 'business_id' => $business->id],
                [
                    'discount_type'   => $discount['discount_type'],
                    'discount_amount' => $discount['discount_amount'],
                    'location_id'     => $location?->id,
                    'brand_id'        => null,
                    'category_id'     => null,
                    'priority'        => $discount['priority'],
                    'starts_at'       => $discount['starts_at'],
                    'ends_at'         => $discount['ends_at'],
                    'is_active'       => 1,
                    'applicable_in_cg' => 0,
                    'spg'             => null,
                ]
            );
        }
    }
}
