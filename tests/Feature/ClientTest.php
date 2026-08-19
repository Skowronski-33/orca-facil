<?php

use App\Models\User;
use App\Models\Client;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->gerente = User::factory()->gerente()->create();
    $this->atendente = User::factory()->atendente()->create();
});

test('admin and gerente can create a client with valid data', function () {
    $this->actingAs($this->gerente);

    $clientData = [
        'name' => 'John Doe',
        'document' => '12345678901',
        'email' => 'john@example.com',
        'phone' => '11999999999',
        'street' => 'Rua A',
        'number' => '123',
        'city' => 'São Paulo',
        'state' => 'SP',
    ];

    $response = $this->post(route('clients.store'), $clientData);
    $response->assertRedirect(route('clients.index'));
    
    $this->assertDatabaseHas('clients', [
        'document' => '12345678901',
    ]);
});

test('client document must be unique', function () {
    Client::factory()->create(['document' => '11111111111']);
    
    $this->actingAs($this->admin);

    $clientData = [
        'name' => 'Mary Jane',
        'document' => '11111111111', // same document
        'email' => 'mary@example.com',
        'phone' => '11999999999',
        'street' => 'Rua B',
        'number' => '456',
        'city' => 'Rio de Janeiro',
        'state' => 'RJ',
    ];

    $response = $this->post(route('clients.store'), $clientData);
    $response->assertSessionHasErrors('document');
});

test('atendente cannot delete a client', function () {
    $client = Client::factory()->create();
    $this->actingAs($this->atendente);

    $response = $this->delete(route('clients.destroy', $client));
    $response->assertStatus(403);
    
    $this->assertDatabaseHas('clients', [
        'id' => $client->id,
    ]);
});

test('admin can delete a client', function () {
    $client = Client::factory()->create();
    $this->actingAs($this->admin);

    $response = $this->delete(route('clients.destroy', $client));
    $response->assertRedirect(route('clients.index'));
    
    $this->assertDatabaseMissing('clients', [
        'id' => $client->id,
    ]);
});
