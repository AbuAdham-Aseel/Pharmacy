<?php

namespace Database\Factories;

use App\Models\Stock;
use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=> fake()->words(2,true),
            'description'=> fake()->sentence(),

            'sub_category_id'=> SubCategory::factory(),
            'stock_id'=> Stock::factory()
        ];
    }
}
