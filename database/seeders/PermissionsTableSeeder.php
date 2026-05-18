<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => 'user.view'],
            ['name' => 'user.create'],
            ['name' => 'user.update'],
            ['name' => 'user.delete'],

            ['name' => 'supplier.view'],
            ['name' => 'supplier.create'],
            ['name' => 'supplier.update'],
            ['name' => 'supplier.delete'],

            ['name' => 'customer.view'],
            ['name' => 'customer.create'],
            ['name' => 'customer.update'],
            ['name' => 'customer.delete'],

            ['name' => 'product.view'],
            ['name' => 'product.create'],
            ['name' => 'product.update'],
            ['name' => 'product.delete'],

            ['name' => 'purchase.view'],
            ['name' => 'purchase.create'],
            ['name' => 'purchase.update'],
            ['name' => 'purchase.delete'],

            ['name' => 'sell.view'],
            ['name' => 'sell.create'],
            ['name' => 'sell.update'],
            ['name' => 'sell.delete'],

            ['name' => 'purchase_n_sell_report.view'],
            ['name' => 'contacts_report.view'],
            ['name' => 'stock_report.view'],
            ['name' => 'tax_report.view'],
            ['name' => 'trending_product_report.view'],
            ['name' => 'register_report.view'],
            ['name' => 'sales_representative.view'],
            ['name' => 'expense_report.view'],

            ['name' => 'business_settings.access'],
            ['name' => 'barcode_settings.access'],
            ['name' => 'invoice_settings.access'],

            ['name' => 'brand.view'],
            ['name' => 'brand.create'],
            ['name' => 'brand.update'],
            ['name' => 'brand.delete'],

            ['name' => 'tax_rate.view'],
            ['name' => 'tax_rate.create'],
            ['name' => 'tax_rate.update'],
            ['name' => 'tax_rate.delete'],

            ['name' => 'unit.view'],
            ['name' => 'unit.create'],
            ['name' => 'unit.update'],
            ['name' => 'unit.delete'],

            ['name' => 'category.view'],
            ['name' => 'category.create'],
            ['name' => 'category.update'],
            ['name' => 'category.delete'],
            ['name' => 'expense.access'],

            ['name' => 'access_all_locations'],
            ['name' => 'dashboard.data'],

            // Roles
            ['name' => 'roles.view'],
            ['name' => 'roles.create'],
            ['name' => 'roles.update'],
            ['name' => 'roles.delete'],

            // Sell extended
            ['name' => 'sell.payments'],
            ['name' => 'sell.delete'],
            ['name' => 'direct_sell.access'],
            ['name' => 'direct_sell.view'],
            ['name' => 'direct_sell.update'],
            ['name' => 'direct_sell.delete'],
            ['name' => 'access_sell_return'],
            ['name' => 'access_own_sell_return'],
            ['name' => 'view_own_sell_only'],
            ['name' => 'view_commission_agent_sell'],
            ['name' => 'view_due_sells_only'],
            ['name' => 'view_overdue_sells_only'],
            ['name' => 'view_paid_sells_only'],
            ['name' => 'view_partial_sells_only'],

            // Purchase extended
            ['name' => 'purchase.payments'],
            ['name' => 'purchase.update_status'],
            ['name' => 'view_own_purchase'],

            // Purchase Order
            ['name' => 'purchase_order.view_all'],
            ['name' => 'purchase_order.view_own'],
            ['name' => 'purchase_order.create'],
            ['name' => 'purchase_order.update'],
            ['name' => 'purchase_order.delete'],

            // Purchase Requisition
            ['name' => 'purchase_requisition.view_all'],
            ['name' => 'purchase_requisition.view_own'],
            ['name' => 'purchase_requisition.create'],
            ['name' => 'purchase_requisition.delete'],

            // Sales Orders
            ['name' => 'so.view_all'],
            ['name' => 'so.view_own'],
            ['name' => 'so.create'],
            ['name' => 'so.update'],
            ['name' => 'so.delete'],

            // Drafts & Quotations
            ['name' => 'draft.view_all'],
            ['name' => 'draft.view_own'],
            ['name' => 'draft.update'],
            ['name' => 'draft.delete'],
            ['name' => 'quotation.view_all'],
            ['name' => 'quotation.view_own'],
            ['name' => 'quotation.update'],
            ['name' => 'quotation.delete'],

            // Expenses
            ['name' => 'all_expense.access'],
            ['name' => 'expense.add'],
            ['name' => 'expense.edit'],
            ['name' => 'expense.delete'],
            ['name' => 'view_own_expense'],
            ['name' => 'expense_report.view'],

            // Accounts
            ['name' => 'account.access'],
            ['name' => 'delete_account_transaction'],
            ['name' => 'edit_account_transaction'],
            ['name' => 'profit_loss_report.view'],

            // Payments
            ['name' => 'delete_purchase_payment'],
            ['name' => 'edit_purchase_payment'],
            ['name' => 'delete_sell_payment'],
            ['name' => 'edit_sell_payment'],
            ['name' => 'edit_pos_payment'],

            // POS / Products
            ['name' => 'access_default_selling_price'],
            ['name' => 'edit_product_price_from_pos_screen'],
            ['name' => 'edit_product_discount_from_pos_screen'],
            ['name' => 'edit_product_price_from_sale_screen'],
            ['name' => 'edit_product_discount_from_sale_screen'],
            ['name' => 'product.opening_stock'],
            ['name' => 'report.stock_details'],

            // Cash Register
            ['name' => 'view_cash_register'],
            ['name' => 'close_cash_register'],

            // Contacts
            ['name' => 'supplier.view_own'],
            ['name' => 'customer.view_own'],
            ['name' => 'customer_irrespective_of_sell'],
            ['name' => 'customer_with_no_sell_one_month'],
            ['name' => 'customer_with_no_sell_three_month'],
            ['name' => 'customer_with_no_sell_six_month'],
            ['name' => 'customer_with_no_sell_one_year'],

            // Shipping
            ['name' => 'access_shipping'],
            ['name' => 'access_own_shipping'],
            ['name' => 'access_commission_agent_shipping'],

            // Misc
            ['name' => 'superadmin'],
            ['name' => 'backup'],
            ['name' => 'manage_modules'],
            ['name' => 'send_notifications'],
            ['name' => 'send_notification'],
            ['name' => 'print_invoice'],
            ['name' => 'configure_dashboard'],
            ['name' => 'access_printers'],
            ['name' => 'access_package_subscriptions'],
            ['name' => 'access_tables'],
            ['name' => 'access_types_of_service'],
            ['name' => 'discount.access'],

            // Restaurant / Bookings
            ['name' => 'crud_all_bookings'],
            ['name' => 'crud_own_bookings'],
            ['name' => 'hms.add_booking_payment'],
            ['name' => 'hms.edit_booking_payment'],
            ['name' => 'hms.delete_booking_payment'],

            // Repair
            ['name' => 'repair.create'],
            ['name' => 'repair.update'],

            // Selling price group
            ['name' => 'selling_price_group.view'],
        ];

        $insert_data = [];
        $time_stamp = \Carbon::now()->toDateTimeString();
        foreach ($data as $d) {
            $d['guard_name'] = 'web';
            $d['created_at'] = $time_stamp;
            $insert_data[] = $d;
        }
        foreach ($insert_data as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name'], 'guard_name' => $permission['guard_name']]
            );
        }
    }
}
