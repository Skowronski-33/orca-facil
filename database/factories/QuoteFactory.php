<?php

namespace Database\Factories;

use App\Models\Quote;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quote>
 */
class QuoteFactory extends Factory
{
    protected $model = Quote::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = now()->year;
        return [
            'quote_number' => 'ORC-' . $year . '-' . fake()->unique()->numerify('####'),
            'client_id' => Client::factory(),
            'user_id' => User::factory(),
            'total_amount' => 0.00,
            'discount' => fake()->randomFloat(2, 0, 50),
            'tax' => fake()->randomFloat(2, 0, 20),
            'status' => 'rascunho',
            'validity_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'observations' => fake()->sentence(),
        ];
    }

    public function rascunho(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rascunho',
        ]);
    }

    public function pendente(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pendente',
        ]);
    }

    public function aprovado(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'aprovado',
        ]);
    }

    public function cancelado(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelado',
        ]);
    }
}
