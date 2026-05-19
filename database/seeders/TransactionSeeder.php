<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\Product;
use App\ProductVariation;
use App\PurchaseLine;
use App\TaxRate;
use App\Transaction;
use App\TransactionPayment;
use App\TransactionSellLine;
use App\User;
use App\Variation;
use App\VariationLocationDetails;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();
        $user     = User::first();

        if (! $business) {
            return;
        }

        $location  = BusinessLocation::where('business_id', $business->id)->first();
        $supplier  = Contact::where('business_id', $business->id)->where('type', 'supplier')->first();
        $customer  = Contact::where('business_id', $business->id)->where('type', 'customer')->where('is_default', 1)->first()
                   ?? Contact::where('business_id', $business->id)->where('type', 'customer')->first();
        $products  = Product::where('business_id', $business->id)->where('enable_stock', 1)->get();

        if (! $location || $products->isEmpty()) {
            $this->command->warn('No location or products found. Run BusinessLocationSeeder and ProductSeeder first.');
            return;
        }

        // ----------------------------------------------------------------
        // Seed purchase transactions
        // ----------------------------------------------------------------
        $purchaseInvoices = ['PO-2024-001', 'PO-2024-002', 'PO-2024-003'];

        foreach ($purchaseInvoices as $invoiceNo) {
            if (Transaction::where('invoice_no', $invoiceNo)->where('business_id', $business->id)->exists()) {
                continue;
            }

            $product   = $products->random();
            $variation = Variation::where('product_id', $product->id)->first();

            if (! $variation) {
                continue;
            }

            $qty           = rand(10, 50);
            $purchasePrice = $variation->default_purchase_price;
            $totalAmount   = $qty * $purchasePrice;

            $transaction = Transaction::create([
                'business_id'      => $business->id,
                'location_id'      => $location->id,
                'type'             => 'purchase',
                'status'           => 'received',
                'payment_status'   => 'paid',
                'contact_id'       => $supplier?->id,
                'invoice_no'       => $invoiceNo,
                'ref_no'           => $invoiceNo,
                'transaction_date' => now()->subDays(rand(10, 60)),
                'total_before_tax' => $totalAmount,
                'tax_id'           => null,
                'tax_amount'       => 0,
                'discount_type'    => 'fixed',
                'discount_amount'  => 0,
                'final_total'      => $totalAmount,
                'created_by'       => $user->id,
            ]);

            PurchaseLine::create([
                'transaction_id'         => $transaction->id,
                'product_id'             => $product->id,
                'variation_id'           => $variation->id,
                'quantity'               => $qty,
                'purchase_price'         => $purchasePrice,
                'purchase_price_inc_tax' => $purchasePrice,
                'item_tax'               => 0,
                'tax_id'                 => null,
                'quantity_sold'          => 0,
                'quantity_adjusted'      => 0,
                'quantity_returned'      => 0,
                'mfg_quantity_used'      => 0,
                'sub_unit_id'            => null,
            ]);

            // Update stock
            VariationLocationDetails::where('variation_id', $variation->id)
                ->where('location_id', $location->id)
                ->increment('qty_available', $qty);

            // Record payment
            TransactionPayment::create([
                'transaction_id' => $transaction->id,
                'amount'         => $totalAmount,
                'method'         => 'cash',
                'is_return'      => 0,
                'paid_on'        => $transaction->transaction_date,
                'created_by'     => $user->id,
                'payment_for'    => $supplier?->id,
            ]);
        }

        // ----------------------------------------------------------------
        // Seed sell transactions
        // ----------------------------------------------------------------
        $sellInvoices = ['INV-2024-001', 'INV-2024-002', 'INV-2024-003', 'INV-2024-004', 'INV-2024-005'];

        foreach ($sellInvoices as $invoiceNo) {
            if (Transaction::where('invoice_no', $invoiceNo)->where('business_id', $business->id)->exists()) {
                continue;
            }

            $product   = $products->random();
            $variation = Variation::where('product_id', $product->id)->first();

            if (! $variation) {
                continue;
            }

            $qty       = rand(1, 5);
            $sellPrice = $variation->sell_price_inc_tax;
            $totalAmt  = $qty * $sellPrice;

            $transaction = Transaction::create([
                'business_id'      => $business->id,
                'location_id'      => $location->id,
                'type'             => 'sell',
                'status'           => 'final',
                'payment_status'   => 'paid',
                'contact_id'       => $customer?->id,
                'invoice_no'       => $invoiceNo,
                'transaction_date' => now()->subDays(rand(1, 30)),
                'total_before_tax' => $totalAmt,
                'tax_id'           => null,
                'tax_amount'       => 0,
                'discount_type'    => 'fixed',
                'discount_amount'  => 0,
                'final_total'      => $totalAmt,
                'created_by'       => $user->id,
                'is_direct_sale'   => 0,
            ]);

            TransactionSellLine::create([
                'transaction_id'             => $transaction->id,
                'product_id'                 => $product->id,
                'variation_id'               => $variation->id,
                'quantity'                   => $qty,
                'unit_price'                 => $sellPrice,
                'unit_price_before_discount' => $sellPrice,
                'unit_price_inc_tax'         => $sellPrice,
                'item_tax'                   => 0,
                'tax_id'                     => null,
                'line_discount_type'         => 'fixed',
                'line_discount_amount'       => 0,
                'lot_no_line_id'             => null,
                'sub_unit_id'               => null,
            ]);

            // Deduct stock
            VariationLocationDetails::where('variation_id', $variation->id)
                ->where('location_id', $location->id)
                ->decrement('qty_available', $qty);

            // Record payment
            TransactionPayment::create([
                'transaction_id' => $transaction->id,
                'amount'         => $totalAmt,
                'method'         => 'cash',
                'is_return'      => 0,
                'paid_on'        => $transaction->transaction_date,
                'created_by'     => $user->id,
                'payment_for'    => $customer?->id,
            ]);
        }
    }
}
