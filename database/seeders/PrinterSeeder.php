<?php

namespace Database\Seeders;

use App\Business;
use App\Printer;
use Illuminate\Database\Seeder;

class PrinterSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $printers = [
            [
                'name'               => 'Main Receipt Printer',
                'connection_type'    => 'network',
                'capability_profile' => 'default',
                'char_per_line'      => 42,
                'ip_address'         => '192.168.1.100',
                'port'               => 9100,
                'path'               => null,
            ],
            [
                'name'               => 'Kitchen Printer',
                'connection_type'    => 'network',
                'capability_profile' => 'simple',
                'char_per_line'      => 42,
                'ip_address'         => '192.168.1.101',
                'port'               => 9100,
                'path'               => null,
            ],
        ];

        foreach ($printers as $printer) {
            Printer::firstOrCreate(
                ['name' => $printer['name'], 'business_id' => $business->id],
                $printer + ['business_id' => $business->id]
            );
        }
    }
}
