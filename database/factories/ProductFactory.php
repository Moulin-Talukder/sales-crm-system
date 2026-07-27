<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Keyboard',
                'Mouse',
                'Monitor',
                'SSD',
                'RAM',
                'Laptop',
                'Headphone',
                'Speaker',
                'Router',
                'Printer'
            ]).' '.fake()->numberBetween(100,999),

            'sku' => strtoupper(fake()->bothify('PRD###??')),

            'price' => fake()->randomFloat(2, 10, 1000),

            'stock_quantity' => fake()->numberBetween(5, 200),
        ];
    }
}