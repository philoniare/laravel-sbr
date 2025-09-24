<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Record>
 */
class RecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => 'Approved',
            'okpo' => (string)fake()->randomNumber(9, true),
            'oked' => fake()->randomElement(['08.11.0', '51.1', '95.1', '28.99.0', '95.2', '10.13.2']),
            'business_address_flat' => fake()->sentence(3),
            'name' => fake()->sentence(8),
            'approved_at' => now()->subDays(fake()->numberBetween(0, 365)),
            'send_id' => (string)fake()->randomNumber(8, true),
            'send_date' => fake()->dateTimeBetween('-10 years', 'now'),
            'subject_full_name' => fake()->sentence(6),
            'subject_short_name' => fake()->words(4, true),
            'organization_legal_form' => fake()->bothify('????##'),
            'ownership_form' => fake()->bothify('EE####'),
            'tax_number' => (string)fake()->randomNumber(8, true),
        ];
    }
}
