<?php

namespace Database\Seeders;

use App\Business;
use App\InvoiceScheme;
use Illuminate\Database\Seeder;

class InvoiceSchemeSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        InvoiceScheme::firstOrCreate(
            ['name' => 'Default', 'business_id' => $business->id],
            [
                'scheme_type'   => 'year',
                'prefix'        => 'INV',
                'start_number'  => 1,
                'invoice_count' => 0,
                'total_digits'  => 4,
                'is_default'    => 1,
            ]
        );
    }
}
