<?php

namespace Database\Seeders;

use App\Business;
use App\Contact;
use App\User;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run()
    {
        $business   = Business::first();
        $created_by = User::first()->id;

        if (! $business) {
            return;
        }

        $suppliers = [
            ['name' => 'ABC Suppliers Ltd',    'supplier_business_name' => 'ABC Suppliers',   'mobile' => '01711111111'],
            ['name' => 'XYZ Trading Co.',      'supplier_business_name' => 'XYZ Trading',     'mobile' => '01711111112'],
            ['name' => 'Global Imports Ltd',   'supplier_business_name' => 'Global Imports',  'mobile' => '01711111113'],
            ['name' => 'National Distributors','supplier_business_name' => 'National Dist.',  'mobile' => '01711111114'],
        ];

        foreach ($suppliers as $supplier) {
            Contact::firstOrCreate(
                ['name' => $supplier['name'], 'business_id' => $business->id],
                [
                    'type'                   => 'supplier',
                    'supplier_business_name' => $supplier['supplier_business_name'],
                    'mobile'                 => $supplier['mobile'],
                    'city'                   => 'Dhaka',
                    'state'                  => 'Dhaka',
                    'country'                => 'Bangladesh',
                    'address_line_1'         => null,
                    'pay_term_number'        => 30,
                    'pay_term_type'          => 'days',
                    'contact_status'         => 'active',
                    'is_default'             => 0,
                    'created_by'             => $created_by,
                ]
            );
        }

        $customers = [
            ['name' => 'Walk-in Customer', 'mobile' => '00000000000', 'is_default' => 1],
            ['name' => 'John Doe',         'mobile' => '01811111111', 'is_default' => 0],
            ['name' => 'Jane Smith',       'mobile' => '01811111112', 'is_default' => 0],
            ['name' => 'Rafiq Ahmed',      'mobile' => '01811111113', 'is_default' => 0],
            ['name' => 'Sultana Begum',    'mobile' => '01811111114', 'is_default' => 0],
        ];

        foreach ($customers as $customer) {
            Contact::firstOrCreate(
                ['name' => $customer['name'], 'business_id' => $business->id],
                [
                    'type'                   => 'customer',
                    'supplier_business_name' => null,
                    'mobile'                 => $customer['mobile'],
                    'city'                   => 'Dhaka',
                    'state'                  => 'Dhaka',
                    'country'                => 'Bangladesh',
                    'address_line_1'         => null,
                    'contact_status'         => 'active',
                    'is_default'             => $customer['is_default'],
                    'created_by'             => $created_by,
                ]
            );
        }
    }
}
