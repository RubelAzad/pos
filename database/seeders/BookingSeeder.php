<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\Restaurant\Booking;
use App\Restaurant\ResTable;
use App\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();
        $user     = User::first();

        if (! $business) {
            return;
        }

        $location  = BusinessLocation::where('business_id', $business->id)->first();
        $customers = Contact::where('business_id', $business->id)->where('type', 'customer')->get();
        $tables    = ResTable::where('business_id', $business->id)->get();

        if ($customers->isEmpty() || $tables->isEmpty()) {
            $this->command->warn('No customers or tables found. Run ContactSeeder and ResTableSeeder first.');
            return;
        }

        $bookings = [
            [
                'contact_id'     => $customers->first()->id,
                'table_id'       => $tables->first()->id,
                'booking_start'  => now()->addDays(1)->setTime(12, 0),
                'booking_end'    => now()->addDays(1)->setTime(14, 0),
                'booking_status' => 'booked',
                'booking_note'   => 'Birthday celebration, please arrange decoration.',
            ],
            [
                'contact_id'     => $customers->skip(1)->first()?->id ?? $customers->first()->id,
                'table_id'       => $tables->skip(1)->first()?->id ?? $tables->first()->id,
                'booking_start'  => now()->addDays(2)->setTime(19, 0),
                'booking_end'    => now()->addDays(2)->setTime(21, 0),
                'booking_status' => 'booked',
                'booking_note'   => 'Anniversary dinner.',
            ],
            [
                'contact_id'     => $customers->first()->id,
                'table_id'       => $tables->first()->id,
                'booking_start'  => now()->subDays(3)->setTime(13, 0),
                'booking_end'    => now()->subDays(3)->setTime(15, 0),
                'booking_status' => 'completed',
                'booking_note'   => null,
            ],
        ];

        foreach ($bookings as $booking) {
            if (! $booking['contact_id']) {
                continue;
            }

            Booking::firstOrCreate(
                [
                    'contact_id'    => $booking['contact_id'],
                    'booking_start' => $booking['booking_start'],
                ],
                [
                    'business_id'    => $business->id,
                    'location_id'    => $location->id,
                    'table_id'       => $booking['table_id'],
                    'waiter_id'      => null,
                    'correspondent_id' => null,
                    'booking_end'    => $booking['booking_end'],
                    'booking_status' => $booking['booking_status'],
                    'booking_note'   => $booking['booking_note'],
                    'created_by'     => $user->id,
                ]
            );
        }
    }
}
