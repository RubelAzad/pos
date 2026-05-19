<?php

namespace Database\Factories;

use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\Restaurant\ResTable;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    protected $model = \App\Restaurant\Booking::class;

    public function definition()
    {
        $business = Business::first();
        $location = BusinessLocation::where('business_id', $business->id)->inRandomOrder()->first();
        $contact  = Contact::where('business_id', $business->id)->where('type', 'customer')->inRandomOrder()->first();
        $user     = User::first();
        $table    = ResTable::where('business_id', $business->id)->inRandomOrder()->first();

        $start = $this->faker->dateTimeBetween('now', '+7 days');
        $end   = (clone $start)->modify('+2 hours');

        return [
            'business_id'    => $business->id,
            'location_id'    => $location?->id,
            'contact_id'     => $contact?->id,
            'table_id'       => $table?->id,
            'waiter_id'      => null,
            'correspondent_id' => null,
            'booking_start'  => $start,
            'booking_end'    => $end,
            'booking_status' => $this->faker->randomElement(['booked', 'completed', 'cancelled']),
            'booking_note'   => $this->faker->optional()->sentence(),
            'created_by'     => $user->id,
        ];
    }
}
