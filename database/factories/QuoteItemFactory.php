<?php

namespace Database\Factories;

use App\Models\QuoteItem;
use App\Models\Quote;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuoteItem>
 */
class QuoteItemFactory extends Factory
{
    protected $model = QuoteItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote_id' => Quote::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 10),
            'unit_price' => 0.00,
            'total_price' => 0.00,
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (QuoteItem $item) {
            if ($item->product && $item->unit_price == 0.00) {
                $item->unit_price = $item->product->price;
            }
            $item->total_price = $item->quantity * $item->unit_price;
        })->afterCreating(function (QuoteItem $item) {
            if ($item->product && $item->unit_price == 0.00) {
                $item->unit_price = $item->product->price;
            }
            $item->total_price = $item->quantity * $item->unit_price;
            $item->saveQuietly();
        });
    }
}
