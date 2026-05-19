<?php

namespace Database\Seeders;

use App\Account;
use App\AccountTransaction;
use App\Business;
use App\User;
use Illuminate\Database\Seeder;

class AccountTransactionSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();
        $user     = User::first();

        if (! $business) {
            return;
        }

        $cashAccount = Account::where('business_id', $business->id)->where('name', 'Cash in Hand')->first();
        $bankAccount = Account::where('business_id', $business->id)->where('name', 'Main Bank Account')->first();

        if (! $cashAccount && ! $bankAccount) {
            $this->command->warn('No accounts found. Run AccountSeeder first.');
            return;
        }

        $entries = [
            [
                'account_id'    => $cashAccount?->id,
                'type'          => 'credit',
                'sub_type'      => 'opening_balance',
                'amount'        => 50000,
                'reff_no'       => 'OB-001',
                'operation_date' => now()->subDays(60),
                'note'          => 'Opening balance for cash account',
            ],
            [
                'account_id'    => $bankAccount?->id,
                'type'          => 'credit',
                'sub_type'      => 'opening_balance',
                'amount'        => 200000,
                'reff_no'       => 'OB-002',
                'operation_date' => now()->subDays(60),
                'note'          => 'Opening balance for bank account',
            ],
            [
                'account_id'    => $cashAccount?->id,
                'type'          => 'debit',
                'sub_type'      => 'deposit',
                'amount'        => 10000,
                'reff_no'       => 'DEP-001',
                'operation_date' => now()->subDays(30),
                'note'          => 'Cash deposited to bank',
            ],
            [
                'account_id'    => $bankAccount?->id,
                'type'          => 'credit',
                'sub_type'      => 'deposit',
                'amount'        => 10000,
                'reff_no'       => 'DEP-001',
                'operation_date' => now()->subDays(30),
                'note'          => 'Bank deposit received',
            ],
        ];

        foreach ($entries as $entry) {
            if (! $entry['account_id']) {
                continue;
            }

            AccountTransaction::firstOrCreate(
                ['reff_no' => $entry['reff_no'], 'account_id' => $entry['account_id']],
                [
                    'type'           => $entry['type'],
                    'sub_type'       => $entry['sub_type'],
                    'amount'         => $entry['amount'],
                    'operation_date' => $entry['operation_date'],
                    'note'           => $entry['note'],
                    'created_by'     => $user->id,
                ]
            );
        }
    }
}
