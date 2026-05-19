<?php

namespace Database\Seeders;

use App\Business;
use App\Contact;
use App\DocumentAndNote;
use App\User;
use Illuminate\Database\Seeder;

class DocumentAndNoteSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();
        $user     = User::first();

        if (! $business) {
            return;
        }

        $contacts = Contact::where('business_id', $business->id)->take(5)->get();

        if ($contacts->isEmpty()) {
            $this->command->warn('No contacts found. Run ContactSeeder first.');
            return;
        }

        $notes = [
            ['heading' => 'Credit Limit Agreement', 'description' => 'Customer agreed to credit limit of BDT 50,000. Terms: 30 days payment.', 'is_private' => 0],
            ['heading' => 'Return Policy Note',     'description' => 'Customer has special return policy arrangement: 15-day return window.', 'is_private' => 0],
            ['heading' => 'Payment Issue',          'description' => 'Customer had payment issue in March. Follow up required.', 'is_private' => 1],
            ['heading' => 'Delivery Instructions',  'description' => 'Always call before delivery. Preferred time: 10am-12pm.', 'is_private' => 0],
            ['heading' => 'Discount Arrangement',   'description' => 'Special 5% discount approved by management for this supplier.', 'is_private' => 1],
        ];

        foreach ($contacts as $i => $contact) {
            $note = $notes[$i % count($notes)];

            DocumentAndNote::firstOrCreate(
                ['notable_id' => $contact->id, 'notable_type' => 'App\\Contact', 'heading' => $note['heading']],
                [
                    'business_id' => $business->id,
                    'description' => $note['description'],
                    'is_private'  => $note['is_private'],
                    'created_by'  => $user->id,
                ]
            );
        }
    }
}
