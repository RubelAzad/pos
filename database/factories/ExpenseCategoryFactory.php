<?php

namespace Database\Factories;

use App\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseCategoryFactory extends Factory
{
    public function definition()
    {
        $business = Business::first();

        return [
            'business_id' => $business->id,
            'name'        => $this->faker->unique()->words(2, true),
            'code'        => strtoupper($this->faker->unique()->bothify('EXP-###')),
            'parent_id'   => null,
        ];
    }

    public function subCategory(int $parentId)
    {
        return $this->state(['parent_id' => $parentId]);
    }
}
