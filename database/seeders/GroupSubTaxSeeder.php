<?php

namespace Database\Seeders;

use App\Business;
use App\TaxRate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupSubTaxSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        // Create a tax group that combines multiple sub-taxes
        $vat5  = TaxRate::where('business_id', $business->id)->where('amount', 5)->where('is_tax_group', 0)->first();
        $vat10 = TaxRate::where('business_id', $business->id)->where('amount', 10)->where('is_tax_group', 0)->first();
        $vat15 = TaxRate::where('business_id', $business->id)->where('amount', 15)->where('is_tax_group', 0)->first();

        if (! $vat5 || ! $vat10) {
            $this->command->warn('Required tax rates not found. Run TaxRateSeeder first.');
            return;
        }

        // Create a tax group (e.g. "VAT + Service Charge = 15%")
        $taxGroup = TaxRate::firstOrCreate(
            ['name' => 'VAT + Service Charge', 'business_id' => $business->id],
            [
                'amount'       => 15,
                'is_tax_group' => 1,
                'for_tax_group' => 0,
                'created_by'   => 1,
            ]
        );

        // Link sub-taxes to the group via group_sub_taxes pivot
        $subTaxes = array_filter([$vat5->id, $vat10->id]);

        foreach ($subTaxes as $taxId) {
            DB::table('group_sub_taxes')->updateOrInsert(
                ['group_tax_id' => $taxGroup->id, 'tax_id' => $taxId]
            );
        }
    }
}
