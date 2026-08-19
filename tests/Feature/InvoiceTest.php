<?php

use App\Models\User;
use App\Models\Quote;
use App\Models\Invoice;
use App\Models\Client;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->gerente = User::factory()->gerente()->create();
});

test('it generates invoice number sequential per year', function () {
    $this->actingAs($this->admin);

    // Travel to 2026
    $this->travelTo(Carbon::parse('2026-01-15 10:00:00'));

    $client = Client::factory()->create();

    // Create quote 1 and convert
    $quote1 = Quote::factory()->pendente()->create(['client_id' => $client->id, 'total_amount' => 100.00]);
    $this->post(route('quotes.convert', $quote1));
    $invoice1 = Invoice::where('quote_id', $quote1->id)->first();
    expect($invoice1->invoice_number)->toBe('NOT-2026-0001');

    // Create quote 2 and convert
    $quote2 = Quote::factory()->pendente()->create(['client_id' => $client->id, 'total_amount' => 200.00]);
    $this->post(route('quotes.convert', $quote2));
    $invoice2 = Invoice::where('quote_id', $quote2->id)->first();
    expect($invoice2->invoice_number)->toBe('NOT-2026-0002');

    // Travel to 2025
    $this->travelTo(Carbon::parse('2025-06-15 10:00:00'));

    // Create quote 3 and convert
    $quote3 = Quote::factory()->pendente()->create(['client_id' => $client->id, 'total_amount' => 300.00]);
    $this->post(route('quotes.convert', $quote3));
    $invoice3 = Invoice::where('quote_id', $quote3->id)->first();
    expect($invoice3->invoice_number)->toBe('NOT-2025-0001');

    $this->travelBack();
});

test('it generates pdf and returns proper response headers', function () {
    $this->actingAs($this->admin);

    $invoice = Invoice::factory()->create();

    $response = $this->get(route('invoices.pdf', $invoice));

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/pdf');
});
