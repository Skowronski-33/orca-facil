<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Quote;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = now()->year;
        return [
            'invoice_number' => 'NOT-' . $year . '-' . fake()->unique()->numerify('####'),
            'quote_id' => Quote::factory()->aprovado(),
            'client_id' => Client::factory(),
            'total_amount' => 0.00,
            'issued_date' => now()->toDateString(),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (Invoice $invoice) {
            if ($invoice->quote) {
                $invoice->client_id = $invoice->quote->client_id;
                $invoice->total_amount = $invoice->quote->total_amount;
            }
        })->afterCreating(function (Invoice $invoice) {
            if ($invoice->quote) {
                $invoice->client_id = $invoice->quote->client_id;
                $invoice->total_amount = $invoice->quote->total_amount;
                $invoice->saveQuietly();
            }
        });
    }
}
