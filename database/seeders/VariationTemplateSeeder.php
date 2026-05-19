<?php

namespace Database\Seeders;

use App\Business;
use App\VariationTemplate;
use App\VariationValueTemplate;
use Illuminate\Database\Seeder;

class VariationTemplateSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();

        if (! $business) {
            return;
        }

        $templates = [
            ['name' => 'Size',   'values' => ['XS', 'S', 'M', 'L', 'XL', 'XXL']],
            ['name' => 'Color',  'values' => ['Red', 'Blue', 'Green', 'Black', 'White', 'Yellow']],
            ['name' => 'Weight', 'values' => ['250g', '500g', '1Kg', '2Kg', '5Kg']],
            ['name' => 'Volume', 'values' => ['100ml', '200ml', '500ml', '1L']],
        ];

        foreach ($templates as $tpl) {
            $template = VariationTemplate::firstOrCreate(
                ['name' => $tpl['name'], 'business_id' => $business->id]
            );

            foreach ($tpl['values'] as $value) {
                VariationValueTemplate::firstOrCreate(
                    ['name' => $value, 'variation_template_id' => $template->id]
                );
            }
        }
    }
}
