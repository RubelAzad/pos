<?php

namespace Database\Seeders;

use App\Business;
use App\InvoiceLayout;
use Illuminate\Database\Seeder;

class InvoiceLayoutSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        InvoiceLayout::firstOrCreate(
            ['name' => 'Default Layout', 'business_id' => $business->id],
            [
                'header_text'           => null,
                'invoice_no_prefix'     => 'INV',
                'invoice_heading'       => 'Invoice',
                'sub_total_label'       => 'Sub Total',
                'discount_label'        => 'Discount',
                'tax_label'             => 'Tax',
                'total_label'           => 'Total',
                'logo'                  => null,
                'show_logo'             => 0,
                'show_business_name'    => 1,
                'show_location_name'    => 1,
                'show_landmark'         => 1,
                'show_city'             => 1,
                'show_state'            => 1,
                'show_zip_code'         => 1,
                'show_country'          => 1,
                'show_mobile_number'    => 1,
                'show_alternate_number' => 0,
                'show_email'            => 0,
                'show_tax_1'            => 1,
                'show_tax_2'            => 0,
                'show_barcode'          => 0,
                'highlight_color'       => '#000000',
                'footer_text'           => null,
                'is_default'            => 1,
            ]
        );
    }
}
