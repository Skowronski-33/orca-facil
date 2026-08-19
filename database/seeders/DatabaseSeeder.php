<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Seed a default company
        $company = \App\Models\Company::create([
            'name' => 'Pro Web Profile',
            'cnpj' => '12.345.678/0001-90',
            'address' => 'Rua das Oliveiras, 1000 - Centro, São Paulo - SP',
            'phone' => '(11) 99999-9999',
            'email' => 'financeiro@empresa.com',
            'website' => 'www.prowebprofile.com',
            'logo' => null,
        ]);

        // 1. Seed initial users (with password '12345678' as requested)
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'company_id' => $company->id,
        ]);

        User::factory()->create([
            'name' => 'Gerente',
            'email' => 'gerente@gerente.com',
            'password' => Hash::make('12345678'),
            'role' => 'gerente',
            'company_id' => $company->id,
        ]);

        User::factory()->create([
            'name' => 'Atendente',
            'email' => 'atendente@atendente.com',
            'password' => Hash::make('12345678'),
            'role' => 'atendente',
            'company_id' => $company->id,
        ]);

        // 2. Seed 5 Clients
        Client::factory(5)->create();

        // 3. Seed 10 Products
        Product::factory(10)->create();
    }
}
