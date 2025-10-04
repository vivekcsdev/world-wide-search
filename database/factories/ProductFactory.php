<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' ' . $this->faker->word(),
            'description' => $this->faker->paragraph(3, true), 
            'category' => $this->faker->randomElement(['Electronics', 'Books', 'Clothing', 'Accessories']),
            'price' => $this->faker->randomFloat(2, 50, 1500),
        ];
    }
}
