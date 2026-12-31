<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'submission_id' => fake()->uuid(),
            'event_id' => fake()->unique()->numberBetween(100, 999999),
            'client_name' => fake()->name(),
            'package_name' => 'Bronze',
            'theme_name' => 'Classic Ivory',
            'paid_on' => now()->toDateString(),
            'amount' => 99000,
        ];
    }
}
