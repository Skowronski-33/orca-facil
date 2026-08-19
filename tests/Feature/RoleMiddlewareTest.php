<?php

use App\Models\User;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;
use App\Models\Invoice;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->gerente = User::factory()->gerente()->create();
    $this->atendente = User::factory()->atendente()->create();
});

test('admin can access all sections', function () {
    $this->actingAs($this->admin);

    $this->get('/users')->assertStatus(200);
    $this->get('/clients')->assertStatus(200);
    $this->get('/products')->assertStatus(200);
    $this->get('/quotes')->assertStatus(200);
    $this->get('/invoices')->assertStatus(200);
});

test('gerente is blocked from user management but can access other sections', function () {
    $this->actingAs($this->gerente);

    $this->get('/users')->assertStatus(403);
    $this->get('/clients')->assertStatus(200);
    $this->get('/products')->assertStatus(200);
    $this->get('/quotes')->assertStatus(200);
    $this->get('/invoices')->assertStatus(200);
});

test('atendente is blocked from users, invoices, conversion and client/product mutation, but can view list', function () {
    $this->actingAs($this->atendente);

    $this->get('/users')->assertStatus(403);
    $this->get('/invoices')->assertStatus(403);

    $quote = Quote::factory()->pendente()->create();
    $this->post("/quotes/{$quote->id}/convert")->assertStatus(403);

    // Can view list
    $this->get('/quotes')->assertStatus(200);
    $this->get('/clients')->assertStatus(200);
    $this->get('/products')->assertStatus(200);

    // Can NOT write/edit clients
    $this->get('/clients/create/new')->assertStatus(403);
    $this->post('/clients', [])->assertStatus(403);
    
    $client = Client::factory()->create();
    $this->get("/clients/{$client->id}/edit")->assertStatus(403);
    $this->put("/clients/{$client->id}", [])->assertStatus(403);
    $this->delete("/clients/{$client->id}")->assertStatus(403);
});
