<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            // ── Core lookup tables (no business dependency) ──────────────────
            BarcodesTableSeeder::class,
            PermissionsTableSeeder::class,
            CurrenciesTableSeeder::class,

            // ── User + Business ──────────────────────────────────────────────
            UserSeeder::class,

            // ── Invoice scheme & layout (before locations) ───────────────────
            InvoiceSchemeSeeder::class,
            InvoiceLayoutSeeder::class,

            // ── Business-dependent core tables ───────────────────────────────
            BusinessLocationSeeder::class,
            UnitSeeder::class,
            TaxRateSeeder::class,
            BrandSeeder::class,
            CategorySeeder::class,

            // ── Accounting ────────────────────────────────────────────────────
            AccountTypeSeeder::class,
            AccountSeeder::class,
            AccountTransactionSeeder::class,

            // ── Tax groups ────────────────────────────────────────────────────
            GroupSubTaxSeeder::class,

            // ── Variation templates ───────────────────────────────────────────
            VariationTemplateSeeder::class,

            // ── Contacts ─────────────────────────────────────────────────────
            ContactSeeder::class,
            DocumentAndNoteSeeder::class,

            // ── Customer groups & selling price groups ────────────────────────
            CustomerGroupSeeder::class,
            SellingPriceGroupSeeder::class,

            // ── Warranties & discounts ────────────────────────────────────────
            WarrantySeeder::class,
            DiscountSeeder::class,

            // ── Restaurant tables ─────────────────────────────────────────────
            ResTableSeeder::class,

            // ── Printers & cash registers ─────────────────────────────────────
            PrinterSeeder::class,
            CashRegisterSeeder::class,

            // ── Expense categories ────────────────────────────────────────────
            ExpenseCategorySeeder::class,

            // ── Notification templates ────────────────────────────────────────
            NotificationTemplateSeeder::class,

            // ── Types of service ──────────────────────────────────────────────
            TypesOfServiceSeeder::class,

            // ── Dashboard configurations ──────────────────────────────────────
            DashboardConfigurationSeeder::class,

            // ── Products (depends on unit, tax, brand, category, location) ────
            ProductSeeder::class,

            // ── Product rack locations ────────────────────────────────────────
            ProductRackSeeder::class,

            // ── Discount ↔ Variation links ────────────────────────────────────
            DiscountVariationSeeder::class,

            // ── Transactions (purchase + sell, with payments & stock) ─────────
            TransactionSeeder::class,

            // ── Restaurant bookings (needs contacts + res_tables) ─────────────
            BookingSeeder::class,
        ]);
    }
}
