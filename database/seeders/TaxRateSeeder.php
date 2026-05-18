<?php

namespace Database\Seeders;

use App\Business;
use App\TaxRate;
use App\User;
use Illuminate\Database\Seeder;

class TaxRateSeeder extends Seeder
{
    public function run()
    {
        $business   = Business::first();
        $created_by = User::first()->id;

        if (! $business) {
            return;
        }

        $taxes = [
            ['name' => 'Tax Free (0%)',  'amount' => 0],
            ['name' => 'VAT 5%',         'amount' => 5],
            ['name' => 'VAT 10%',        'amount' => 10],
            ['name' => 'VAT 15%',        'amount' => 15],
            ['name' => 'VAT 20%',        'amount' => 20],
        ];

        foreach ($taxes as $tax) {
            TaxRate::firstOrCreate(
                ['name' => $tax['name'], 'business_id' => $business->id],
                ['amount' => $tax['amount'], 'is_tax_group' => 0, 'created_by' => $created_by]
            );
        }
    }
}
