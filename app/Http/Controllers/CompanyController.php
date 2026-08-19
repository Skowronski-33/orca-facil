<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $companies = Company::all();
        } elseif ($user->isGerente()) {
            $companies = Company::where('id', $user->company_id)->get();
        } else {
            abort(403, 'Acesso não autorizado.');
        }

        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Admin or Gerente can create
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isGerente()) {
            abort(403, 'Acesso não autorizado.');
        }

        // If they already have a company and are a Gerente, they shouldn't create another
        if ($user->isGerente() && $user->company_id) {
            return redirect()->route('companies.index')
                ->with('error', 'Você já possui uma empresa associada.');
        }

        return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isGerente()) {
            abort(403, 'Acesso não autorizado.');
        }

        if ($user->isGerente() && $user->company_id) {
            return redirect()->route('companies.index')
                ->with('error', 'Você já possui uma empresa associada.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cnpj' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('companies', 'public');
            $validated['logo'] = $path;
        }

        $company = Company::create($validated);

        // Auto-associate the creator if they don't have a company yet
        if (!$user->company_id) {
            $user->update(['company_id' => $company->id]);
        }

        return redirect()->route('companies.index')
            ->with('success', 'Empresa cadastrada com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        $user = auth()->user();

        // Admin can edit anything. Gerente can only edit their own.
        if (!$user->isAdmin() && ($user->isGerente() && $user->company_id !== $company->id)) {
            abort(403, 'Acesso não autorizado.');
        }

        return view('companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && ($user->isGerente() && $user->company_id !== $company->id)) {
            abort(403, 'Acesso não autorizado.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cnpj' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $path = $request->file('logo')->store('companies', 'public');
            $validated['logo'] = $path;
        }

        $company->update($validated);

        return redirect()->route('companies.index')
            ->with('success', 'Empresa atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        // Only admin can delete
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acesso não autorizado.');
        }

        // Delete logo file if exists
        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Empresa excluída com sucesso!');
    }
}
