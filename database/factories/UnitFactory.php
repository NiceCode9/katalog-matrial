<?php

namespace Database\Factories;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->numerify('U###'),
            'symbol' => fake()->randomElement(['pcs', 'sak', 'm²', 'm³', 'btg']),
            'name' => fake()->word(),
            'is_discrete' => true,
            'decimals' => 0,
        ];
    }
}
