<?php

namespace Database\Factories;

use App\Models\CalcMethod;
use App\Models\WorkType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CalcMethod>
 */
class CalcMethodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'work_type_id' => WorkType::factory(),
            'code' => fake()->unique()->bothify('method-####'),
            'name' => fake()->words(2, true),
            'is_active' => true,
        ];
    }
}
