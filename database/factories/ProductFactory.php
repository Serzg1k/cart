<?php

namespace Database\Factories;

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
            // Random product name
            'name'        => $this->faker->words(3, true),

            // Random product description
            'description' => $this->faker->paragraph(),

            // Random price between 100 and 50 000 with 2 decimals
            'price'       => $this->faker->randomFloat(2, 100, 50000),

            // Simple placeholder image URL with product name
            'image_url'   => 'https://via.placeholder.com/400x300?text=' .
                urlencode($this->faker->words(2, true)),
        ];
    }
}
