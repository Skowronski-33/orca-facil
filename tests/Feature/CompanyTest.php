<?php

use App\Models\User;
use App\Models\Company;

test('admin can view companies listing', function () {
    $admin = User::factory()->admin()->create();
    Company::factory()->count(3)->create();

    $response = $this->actingAs($admin)->get(route('companies.index'));

    $response->assertStatus(200);
});

test('gerente can only see their own company', function () {
    $gerente = User::factory()->gerente()->create();
    $otherCompany = Company::factory()->create();

    $response = $this->actingAs($gerente)->get(route('companies.index'));

    $response->assertStatus(200);
    $response->assertSee($gerente->company->name);
    $response->assertDontSee($otherCompany->name);
});

test('atendente is blocked from companies index', function () {
    $atendente = User::factory()->atendente()->create();

    $response = $this->actingAs($atendente)->get(route('companies.index'));

    $response->assertStatus(403);
});

test('admin can create a company', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('companies.store'), [
        'name' => 'New Test Company',
        'cnpj' => '00.000.000/0001-00',
    ]);

    $response->assertRedirect(route('companies.index'));
    $this->assertDatabaseHas('companies', ['name' => 'New Test Company']);
});

test('gerente can edit only their own company', function () {
    $gerente = User::factory()->gerente()->create();
    $otherCompany = Company::factory()->create();

    // Edit own company
    $response = $this->actingAs($gerente)->get(route('companies.edit', $gerente->company));
    $response->assertStatus(200);

    // Edit other company
    $response = $this->actingAs($gerente)->get(route('companies.edit', $otherCompany));
    $response->assertStatus(403);
});

test('user without company is redirected', function () {
    // Disable middleware bypass array checks to test redirect on dashboard
    $userWithoutCompany = User::factory()->create(['company_id' => null]);
    $adminWithoutCompany = User::factory()->admin()->create(['company_id' => null]);

    // Atendente is redirected to no-company
    $response = $this->actingAs($userWithoutCompany)->get(route('dashboard'));
    $response->assertRedirect(route('no-company'));

    // Admin is redirected to companies.create
    $response = $this->actingAs($adminWithoutCompany)->get(route('dashboard'));
    $response->assertRedirect(route('companies.create'));
});
