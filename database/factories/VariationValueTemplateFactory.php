<?php

namespace Database\Factories;

use App\VariationTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariationValueTemplateFactory extends Factory
{
    public function definition()
    {
        return [
            'variation_template_id' => VariationTemplate::inRandomOrder()->first()?->id,
            'name'                  => $this->faker->word(),
        ];
    }
}
