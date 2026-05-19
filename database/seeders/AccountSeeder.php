<?php

namespace Database\Seeders;

use App\Account;
use App\AccountType;
use App\Business;
use App\User;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run()
    {
        $business   = Business::first();
        $user       = User::first();

        if (! $business) {
            return;
        }

        $cashType       = AccountType::where('name', 'Cash & Bank')->where('business_id', $business->id)->first();
        $receivableType = AccountType::where('name', 'Accounts Receivable')->where('business_id', $business->id)->first();
        $payableType    = AccountType::where('name', 'Accounts Payable')->where('business_id', $business->id)->first();
        $expenseType    = AccountType::where('name', 'Operating Expenses')->where('business_id', $business->id)->first();

        $accounts = [
            ['name' => 'Cash in Hand',       'account_number' => '1001', 'account_type_id' => $cashType?->id],
            ['name' => 'Main Bank Account',  'account_number' => '1002', 'account_type_id' => $cashType?->id],
            ['name' => 'Petty Cash',         'account_number' => '1003', 'account_type_id' => $cashType?->id],
            ['name' => 'Accounts Receivable','account_number' => '1100', 'account_type_id' => $receivableType?->id],
            ['name' => 'Accounts Payable',   'account_number' => '2001', 'account_type_id' => $payableType?->id],
            ['name' => 'Office Expenses',    'account_number' => '5001', 'account_type_id' => $expenseType?->id],
            ['name' => 'Utilities Expenses', 'account_number' => '5002', 'account_type_id' => $expenseType?->id],
        ];

        foreach ($accounts as $account) {
            Account::firstOrCreate(
                ['name' => $account['name'], 'business_id' => $business->id],
                [
                    'account_number'  => $account['account_number'],
                    'account_type_id' => $account['account_type_id'],
                    'is_closed'       => 0,
                    'created_by'      => $user->id,
                ]
            );
        }
    }
}
