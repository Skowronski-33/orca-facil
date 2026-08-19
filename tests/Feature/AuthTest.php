<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('unauthenticated users are redirected to login', function () {
    $response = $this->get('/dashboard');
    $response->assertRedirect('/login');
});

test('login with valid credentials works', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('12345678'),
    ]);

    $response = $this->post('/login', [
        'email' => 'test@example.com',
        'password' => '12345678',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect('/dashboard');
});

test('user role is saved correctly after registration', function () {
    $response = $this->post('/register', [
        'name' => 'New User',
        'email' => 'newuser@example.com',
        'password' => '12345678',
        'password_confirmation' => '12345678',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    
    $user = User::where('email', 'newuser@example.com')->first();
    expect($user)->not->toBeNull();
    // Default role should be 'atendente'
    expect($user->role)->toBe('atendente');
});
