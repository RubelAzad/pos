<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            // Core lookup tables (no business dependency)
            BarcodesTableSeeder::class,
            PermissionsTableSeeder::class,
            CurrenciesTableSeeder::class,

            // User + Business (business depends on user & currency)
            UserSeeder::class,

            // Invoice scheme & layout must exist before business locations
            InvoiceSchemeSeeder::class,
            InvoiceLayoutSeeder::class,

            // Business-dependent tables (order matters)
            BusinessLocationSeeder::class,
            UnitSeeder::class,
            TaxRateSeeder::class,
            BrandSeeder::class,
            CategorySeeder::class,
            ContactSeeder::class,

            // Products last (depends on unit, tax, brand, category, location)
            ProductSeeder::class,
        ]);
    }
}
