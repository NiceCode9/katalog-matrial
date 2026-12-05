<?php

namespace Database\Factories;

use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    protected static int $sequence = 0;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        self::$sequence++;

        return [
            'code' => 'RFQ-TEST-'.str_pad((string) self::$sequence, 4, '0', STR_PAD_LEFT),
            'submission_token' => (string) Str::uuid(),
            'type' => 'rfq',
            'source' => 'rfq',
            'company_name' => fake()->company(),
            'pic_name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->safeEmail(),
            'status' => 'baru',
            'consented_at' => now(),
        ];
    }
}
