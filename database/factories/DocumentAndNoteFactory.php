<?php

namespace Database\Factories;

use App\Business;
use App\Contact;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentAndNoteFactory extends Factory
{
    protected $model = \App\DocumentAndNote::class;

    public function definition()
    {
        $business = Business::first();
        $user     = User::first();
        $contact  = Contact::where('business_id', $business->id)->inRandomOrder()->first();

        return [
            'business_id'  => $business->id,
            'notable_id'   => $contact?->id,
            'notable_type' => 'App\\Contact',
            'heading'      => $this->faker->sentence(4),
            'description'  => $this->faker->optional()->paragraph(),
            'is_private'   => $this->faker->boolean(20),
            'created_by'   => $user->id,
        ];
    }
}
