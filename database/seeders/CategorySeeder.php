<?php

namespace Database\Seeders;

use App\Business;
use App\Category;
use App\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $business   = Business::first();
        $created_by = User::first()->id;

        if (! $business) {
            return;
        }

        $productCategories = [
            'Electronics', 'Clothing', 'Food & Beverage',
            'Health & Beauty', 'Home & Garden', 'Sports & Outdoors',
            'Stationery', 'Automotive',
        ];

        foreach ($productCategories as $name) {
            $parent = Category::firstOrCreate(
                ['name' => $name, 'business_id' => $business->id, 'category_type' => 'product'],
                ['parent_id' => 0, 'created_by' => $created_by]
            );

            // one sub-category per parent
            Category::firstOrCreate(
                ['name' => $name . ' - General', 'business_id' => $business->id, 'category_type' => 'product'],
                ['parent_id' => $parent->id, 'created_by' => $created_by]
            );
        }

        $expenseCategories = ['Rent', 'Utilities', 'Salaries', 'Marketing', 'Maintenance'];

        foreach ($expenseCategories as $name) {
            Category::firstOrCreate(
                ['name' => $name, 'business_id' => $business->id, 'category_type' => 'expense'],
                ['parent_id' => 0, 'created_by' => $created_by]
            );
        }
    }
}
