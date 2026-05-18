<?php

namespace Database\Factories;

use App\Business;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition()
    {
        return [
            'name'          => $this->faker->unique()->word() . ' Category',
            'business_id'   => Business::first()->id,
            'short_code'    => strtoupper($this->faker->lexify('???')),
            'parent_id'     => 0,
            'category_type' => 'product',
            'created_by'    => User::first()->id,
        ];
    }

    public function expense()
    {
        return $this->state(['category_type' => 'expense', 'parent_id' => 0]);
    }

    public function subCategory(int $parentId)
    {
        return $this->state(['parent_id' => $parentId]);
    }
}
