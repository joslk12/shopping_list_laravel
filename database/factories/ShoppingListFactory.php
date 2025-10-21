<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShoppingListFactory extends Factory
{
    public function definition(): array
    {
        return [
            'total' => $this->faker->randomFloat(2, 0, 500),
        ];
    }
}
