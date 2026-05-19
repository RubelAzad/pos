<?php

namespace Database\Seeders;

use App\Business;
use App\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $templates = [
            [
                'template_for' => 'new_sale',
                'subject'      => 'Invoice #{invoice_no} from {business_name}',
                'email_body'   => "Dear {customer_name},\n\nThank you for your purchase. Please find your invoice attached.\n\nInvoice No: {invoice_no}\nTotal: {total_amount}\n\nRegards,\n{business_name}",
                'sms_body'     => "Dear {customer_name}, your invoice {invoice_no} total {total_amount} from {business_name}. Thank you!",
            ],
            [
                'template_for' => 'payment_received',
                'subject'      => 'Payment Received - {invoice_no}',
                'email_body'   => "Dear {customer_name},\n\nWe have received your payment of {payment_amount} for invoice {invoice_no}.\n\nThank you!\n{business_name}",
                'sms_body'     => "Dear {customer_name}, payment {payment_amount} received for {invoice_no}. Thanks! {business_name}",
            ],
            [
                'template_for' => 'purchase_received',
                'subject'      => 'Purchase Received - {ref_no}',
                'email_body'   => "Purchase {ref_no} has been received.\n\nTotal: {total_amount}\n\n{business_name}",
                'sms_body'     => "Purchase {ref_no} received. Total: {total_amount}. {business_name}",
            ],
            [
                'template_for' => 'new_expense',
                'subject'      => 'New Expense Recorded - {ref_no}',
                'email_body'   => "A new expense has been recorded.\n\nRef: {ref_no}\nAmount: {total_amount}\n\n{business_name}",
                'sms_body'     => "Expense {ref_no} of {total_amount} recorded. {business_name}",
            ],
        ];

        foreach ($templates as $tpl) {
            NotificationTemplate::firstOrCreate(
                ['template_for' => $tpl['template_for'], 'business_id' => $business->id],
                [
                    'subject'       => $tpl['subject'],
                    'email_body'    => $tpl['email_body'],
                    'sms_body'      => $tpl['sms_body'],
                    'whatsapp_text' => null,
                    'cc'            => null,
                    'bcc'           => null,
                    'auto_send'     => 0,
                    'auto_send_sms' => 0,
                ]
            );
        }
    }
}
