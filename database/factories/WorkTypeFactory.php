<?php

namespace Database\Factories;

use App\Models\WorkType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<WorkType>
 */
class WorkTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $name = ucfirst(fake()->unique()->word()),
            'slug' => Str::slug($name),
            'geometry_kind' => 'wall',
            'basis_unit_code' => 'm2',
            'default_wastage' => 10,
        ];
    }
}
