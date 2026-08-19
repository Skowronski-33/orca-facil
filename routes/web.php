<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CompanyController;
use App\Models\Quote;
use App\Models\Client;
use App\Models\Product;
use App\Models\Invoice;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard (which redirects to login if unauthenticated)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated & Company Associated Routes
Route::middleware(['auth', 'company'])->group(function () {

    // Dashboard with statistics
    Route::get('/dashboard', function () {
        $stats = [
            'total_quotes' => Quote::count(),
            'pending_quotes' => Quote::where('status', 'pendente')->count(),
            'approved_quotes' => Quote::where('status', 'aprovado')->count(),
            'cancelled_quotes' => Quote::where('status', 'cancelado')->count(),
            'total_clients' => Client::count(),
            'total_products' => Product::count(),
            'total_invoices' => Invoice::count(),
            'total_revenue' => Invoice::sum('total_amount')
        ];

        return view('dashboard', compact('stats'));
    })->name('dashboard');

    // Profile routes (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. USER ROUTES (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    // 2. CLIENT ROUTES
    // Read actions (All authenticated roles)
    Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    // Write actions (Admin & Gerente only)
    Route::middleware('role:admin,gerente')->group(function () {
        Route::get('clients/create/new', [ClientController::class, 'create'])->name('clients.create');
        Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
        Route::get('clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
        Route::put('clients/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    });

    // 3. PRODUCT ROUTES
    // Read actions (All authenticated roles)
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    // Write actions (Admin & Gerente only)
    Route::middleware('role:admin,gerente')->group(function () {
        Route::get('products/create/new', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // 4. QUOTE ROUTES (All authenticated roles can access resource, checks handled inside actions)
    Route::resource('quotes', QuoteController::class);
    Route::get('quotes/{quote}/pdf', [QuoteController::class, 'generatePDF'])->name('quotes.pdf');

    // 5. INVOICE ROUTES (Admin & Gerente only)
    Route::middleware('role:admin,gerente')->group(function () {
        Route::post('quotes/{quote}/convert', [QuoteController::class, 'convertToInvoice'])->name('quotes.convert');
        Route::resource('invoices', InvoiceController::class)->only(['index', 'show']);
        Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'generatePDF'])->name('invoices.pdf');
    });

    // 6. COMPANY ROUTES (Admin & Gerente can view/edit)
    Route::middleware('role:admin,gerente')->group(function () {
        Route::resource('companies', CompanyController::class)->except(['show']);
    });
});

// Fallback routes for users without a company (accessible with auth, bypassed by the company middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/no-company', function () {
        return view('no-company');
    })->name('no-company');

    // Enable accessing the create/store company routes if the user doesn't have a company yet
    Route::middleware('role:admin,gerente')->group(function () {
        Route::get('companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('companies', [CompanyController::class, 'store'])->name('companies.store');
    });
});

require __DIR__.'/auth.php';
