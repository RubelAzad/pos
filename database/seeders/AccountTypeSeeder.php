<?php

namespace Database\Seeders;

use App\AccountType;
use App\Business;
use Illuminate\Database\Seeder;

class AccountTypeSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        // Top-level account types (parent_account_type_id = null)
        $parents = [
            'Asset',
            'Liability',
            'Equity',
            'Revenue',
            'Expense',
        ];

        $parentIds = [];
        foreach ($parents as $name) {
            $type = AccountType::firstOrCreate(
                ['name' => $name, 'business_id' => $business->id, 'parent_account_type_id' => null]
            );
            $parentIds[$name] = $type->id;
        }

        // Sub-types (parent_account_type_id = parent id)
        $subTypes = [
            'Asset'     => ['Cash & Bank', 'Accounts Receivable', 'Inventory', 'Fixed Assets', 'Other Assets'],
            'Liability' => ['Accounts Payable', 'Loans Payable', 'Other Liabilities'],
            'Equity'    => ['Owner Equity', 'Retained Earnings'],
            'Revenue'   => ['Sales Revenue', 'Other Income'],
            'Expense'   => ['Cost of Goods Sold', 'Operating Expenses', 'Utilities', 'Salaries'],
        ];

        foreach ($subTypes as $parentName => $children) {
            foreach ($children as $childName) {
                AccountType::firstOrCreate(
                    ['name' => $childName, 'business_id' => $business->id],
                    ['parent_account_type_id' => $parentIds[$parentName]]
                );
            }
        }
    }
}
