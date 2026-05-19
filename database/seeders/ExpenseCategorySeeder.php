<?php

namespace Database\Seeders;

use App\Business;
use App\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $categories = [
            ['name' => 'Rent & Utilities',  'code' => 'RU-001', 'sub' => ['Rent', 'Electricity', 'Water', 'Internet']],
            ['name' => 'Salaries & Wages',  'code' => 'SW-001', 'sub' => ['Staff Salary', 'Overtime', 'Bonus']],
            ['name' => 'Office Supplies',   'code' => 'OS-001', 'sub' => ['Stationery', 'Printing', 'Packaging']],
            ['name' => 'Marketing',         'code' => 'MK-001', 'sub' => ['Advertising', 'Social Media', 'Promotions']],
            ['name' => 'Transportation',    'code' => 'TR-001', 'sub' => ['Delivery', 'Fuel', 'Vehicle Maintenance']],
            ['name' => 'Miscellaneous',     'code' => 'MS-001', 'sub' => []],
        ];

        foreach ($categories as $cat) {
            $parent = ExpenseCategory::firstOrCreate(
                ['name' => $cat['name'], 'business_id' => $business->id],
                ['code' => $cat['code'], 'parent_id' => null]
            );

            foreach ($cat['sub'] as $subName) {
                ExpenseCategory::firstOrCreate(
                    ['name' => $subName, 'business_id' => $business->id, 'parent_id' => $parent->id],
                    ['code' => null]
                );
            }
        }
    }
}
