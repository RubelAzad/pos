<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationTemplateFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        $templates = ['new_sale', 'payment_received', 'purchase_received', 'new_expense'];

        return [
            'business_id'     => $business->id,
            'template_for'    => $this->faker->randomElement($templates),
            'subject'         => $this->faker->sentence(5),
            'email_body'      => $this->faker->paragraph(),
            'sms_body'        => $this->faker->sentence(),
            'whatsapp_text'   => null,
            'cc'              => null,
            'bcc'             => null,
            'auto_send'       => 0,
            'auto_send_sms'   => 0,
        ];
    }
}
