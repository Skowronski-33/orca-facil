<?php

use App\Models\User;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Invoice;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->gerente = User::factory()->gerente()->create();
    $this->atendente = User::factory()->atendente()->create();
});

test('it generates quote number sequential per year', function () {
    $client = Client::factory()->create();
    $product = Product::factory()->create();
    
    $this->actingAs($this->admin);

    // Travel to 2026
    $this->travelTo(Carbon::parse('2026-01-15 10:00:00'));

    $quoteData1 = [
        'client_id' => $client->id,
        'validity_date' => '2026-02-15',
        'status' => 'rascunho',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 1]
        ]
    ];

    $this->post(route('quotes.store'), $quoteData1);
    $quote1 = Quote::latest('id')->first();
    expect($quote1->quote_number)->toBe('ORC-2026-0001');

    // Create second quote in 2026
    $this->post(route('quotes.store'), $quoteData1);
    $quote2 = Quote::latest('id')->first();
    expect($quote2->quote_number)->toBe('ORC-2026-0002');

    // Travel to 2025
    $this->travelTo(Carbon::parse('2025-06-15 10:00:00'));

    $quoteData2 = [
        'client_id' => $client->id,
        'validity_date' => '2025-07-15',
        'status' => 'rascunho',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 1]
        ]
    ];

    $this->post(route('quotes.store'), $quoteData2);
    $quote3 = Quote::latest('id')->first();
    expect($quote3->quote_number)->toBe('ORC-2025-0001');
    
    $this->travelBack();
});

test('it calculates total correctly with discount and tax', function () {
    $client = Client::factory()->create();
    $productA = Product::factory()->create(['price' => 100.00]);
    $productB = Product::factory()->create(['price' => 50.00]);

    $quoteData = [
        'client_id' => $client->id,
        'items' => [
            ['product_id' => $productA->id, 'quantity' => 2], // 200.00
            ['product_id' => $productB->id, 'quantity' => 1], // 50.00
        ],
        'discount' => 25.00, // discount 25.00 flat
        'tax' => 18.00, // tax 18.00%
        'status' => 'rascunho',
        'validity_date' => now()->addDays(10)->toDateString(),
    ];

    $this->actingAs($this->admin)->post(route('quotes.store'), $quoteData);
    
    $quote = Quote::latest('id')->first();
    // Subtotal = 250.00
    // Subtotal with Discount = 225.00
    // Tax Amount = 225.00 * 18% = 40.50
    // Total Amount = 225.00 + 40.50 = 265.50
    expect((float)$quote->total_amount)->toEqual(265.50);
});

test('it copies product price to quote item on creation', function () {
    $client = Client::factory()->create();
    $product = Product::factory()->create(['price' => 199.90]);

    $quoteData = [
        'client_id' => $client->id,
        'validity_date' => now()->addDays(10)->toDateString(),
        'discount' => 0.00,
        'tax' => 0.00,
        'status' => 'rascunho',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 1]
        ],
    ];

    $this->actingAs($this->admin)->post(route('quotes.store'), $quoteData);

    $quoteItem = QuoteItem::latest('id')->first();
    expect((float)$quoteItem->unit_price)->toEqual(199.90);

    // Update product price
    $product->update(['price' => 300.00]);

    // Verify quote item price is frozen
    $quoteItem->refresh();
    expect((float)$quoteItem->unit_price)->toEqual(199.90);
});

test('it cannot edit approved or canceled quote', function () {
    // 1. Approved quote
    $quoteApproved = Quote::factory()->aprovado()->create();
    
    $this->actingAs($this->admin);

    $this->get(route('quotes.edit', $quoteApproved))
        ->assertRedirect(route('quotes.index'))
        ->assertSessionHas('error');

    $this->put(route('quotes.update', $quoteApproved), [
        'client_id' => $quoteApproved->client_id,
        'validity_date' => now()->addDays(5)->toDateString(),
        'status' => 'rascunho',
        'items' => [['product_id' => Product::factory()->create()->id, 'quantity' => 1]]
    ])
        ->assertRedirect(route('quotes.index'))
        ->assertSessionHas('error');

    // 2. Canceled quote
    $quoteCanceled = Quote::factory()->cancelado()->create();

    $this->get(route('quotes.edit', $quoteCanceled))
        ->assertRedirect(route('quotes.index'))
        ->assertSessionHas('error');

    $this->put(route('quotes.update', $quoteCanceled), [
        'client_id' => $quoteCanceled->client_id,
        'validity_date' => now()->addDays(5)->toDateString(),
        'status' => 'rascunho',
        'items' => [['product_id' => Product::factory()->create()->id, 'quantity' => 1]]
    ])
        ->assertRedirect(route('quotes.index'))
        ->assertSessionHas('error');
});

test('it converts quote to invoice and blocks editing', function () {
    $quote = Quote::factory()->pendente()->create();
    $product = Product::factory()->create(['price' => 100.00]);
    
    // Add item manually so totals calculation works during testing
    QuoteItem::create([
        'quote_id' => $quote->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 100.00,
        'total_price' => 200.00,
    ]);
    
    $quote->update(['total_amount' => 200.00]);

    $this->actingAs($this->admin);

    $response = $this->post(route('quotes.convert', $quote));
    $response->assertRedirect(route('invoices.index'));
    
    $quote->refresh();
    expect($quote->status)->toBe('aprovado');

    $invoice = Invoice::where('quote_id', $quote->id)->first();
    expect($invoice)->not->toBeNull();
    
    // NOT-YEAR-SEQUENCE format
    $year = now()->year;
    expect($invoice->invoice_number)->toStartWith("NOT-{$year}-");
    expect((float)$invoice->total_amount)->toEqual(200.00);

    // Try to edit approved quote
    $this->get(route('quotes.edit', $quote))
        ->assertRedirect(route('quotes.index'))
        ->assertSessionHas('error');
});

test('it prevents attendant from converting', function () {
    $quote = Quote::factory()->pendente()->create();
    
    $this->actingAs($this->atendente);

    $response = $this->post(route('quotes.convert', $quote));
    $response->assertStatus(403);
});
