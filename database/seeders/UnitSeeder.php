<?php

namespace Database\Seeders;

use App\Business;
use App\Unit;
use App\User;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run()
    {
        $business   = Business::first();
        $created_by = User::first()->id;

        if (! $business) {
            return;
        }

        $units = [
            ['actual_name' => 'Piece',    'short_name' => 'Pcs', 'allow_decimal' => 0],
            ['actual_name' => 'Kilogram', 'short_name' => 'Kg',  'allow_decimal' => 1],
            ['actual_name' => 'Gram',     'short_name' => 'g',   'allow_decimal' => 1],
            ['actual_name' => 'Liter',    'short_name' => 'Ltr', 'allow_decimal' => 1],
            ['actual_name' => 'Box',      'short_name' => 'Box', 'allow_decimal' => 0],
            ['actual_name' => 'Dozen',    'short_name' => 'Dz',  'allow_decimal' => 0],
            ['actual_name' => 'Meter',    'short_name' => 'Mtr', 'allow_decimal' => 1],
            ['actual_name' => 'Packet',   'short_name' => 'Pkt', 'allow_decimal' => 0],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['actual_name' => $unit['actual_name'], 'business_id' => $business->id],
                ['short_name' => $unit['short_name'], 'allow_decimal' => $unit['allow_decimal'], 'created_by' => $created_by]
            );
        }
    }
}
