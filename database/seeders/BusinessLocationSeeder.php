<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\InvoiceLayout;
use App\InvoiceScheme;
use Illuminate\Database\Seeder;

class BusinessLocationSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $scheme = InvoiceScheme::where('business_id', $business->id)->first();
        $layout = InvoiceLayout::where('business_id', $business->id)->first();

        if (! $scheme || ! $layout) {
            $this->command->warn('Run InvoiceSchemeSeeder and InvoiceLayoutSeeder first.');
            return;
        }

        $locations = [
            [
                'business_id'           => $business->id,
                'name'                  => 'Main Branch',
                'landmark'              => 'Head Office',
                'country'               => 'Bangladesh',
                'state'                 => 'Dhaka',
                'city'                  => 'Dhaka',
                'zip_code'              => '1000',
                'mobile'                => '01700000001',
                'alternate_number'      => null,
                'email'                 => 'main@mybusiness.com',
                'invoice_scheme_id'     => $scheme->id,
                'invoice_layout_id'     => $layout->id,
                'sale_invoice_layout_id' => $layout->id,
            ],
            [
                'business_id'           => $business->id,
                'name'                  => 'Branch Office',
                'landmark'              => 'Chittagong Road',
                'country'               => 'Bangladesh',
                'state'                 => 'Chittagong',
                'city'                  => 'Chittagong',
                'zip_code'              => '4000',
                'mobile'                => '01700000002',
                'alternate_number'      => null,
                'email'                 => 'branch@mybusiness.com',
                'invoice_scheme_id'     => $scheme->id,
                'invoice_layout_id'     => $layout->id,
                'sale_invoice_layout_id' => $layout->id,
            ],
        ];

        foreach ($locations as $location) {
            BusinessLocation::firstOrCreate(
                ['business_id' => $location['business_id'], 'name' => $location['name']],
                $location
            );
        }
    }
}
