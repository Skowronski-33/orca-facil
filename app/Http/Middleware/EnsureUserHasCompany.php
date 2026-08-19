<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasCompany
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            if (!$user->company_id) {
                // Allow logout, creating a company, storing it, or accessing the fallback page
                $allowedRoutes = [
                    'logout',
                    'companies.create',
                    'companies.store',
                    'no-company',
                ];

                $currentRouteName = $request->route() ? $request->route()->getName() : null;

                if (!in_array($currentRouteName, $allowedRoutes)) {
                    if ($user->isAdmin() || $user->isGerente()) {
                        return redirect()->route('companies.create')
                            ->with('error', 'Cadastre os dados da sua empresa para continuar.');
                    }

                    return redirect()->route('no-company');
                }
            }
        }

        return $next($request);
    }
}
