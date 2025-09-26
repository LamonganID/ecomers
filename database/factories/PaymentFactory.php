<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Payment;
use App\Models\Orders;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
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
            //
            'order_id' => Orders::inRandomOrder()->first()->id ?? 1,
            'amount' => $this->faker->randomFloat(2, 1, 100000),
            'method' => $this->faker->randomElement(['credit_card', 'bank_transfer', 'e-wallet']),
            'status' => $this->faker->randomElement(['pending', 'paid', 'failed', 'refunded']),
            'paid_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
