<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InitializeTenancy
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = null;

        // 1. Try to resolve from route parameter (for public portfolio)
        $tenantParam = $request->route('tenant');
        if ($tenantParam) {
            if ($tenantParam instanceof Tenant) {
                $tenant = $tenantParam;
            } else {
                $tenant = Tenant::active()->where('slug', $tenantParam)->first();
            }
        }

        // 2. Try to resolve from authenticated user (for dashboard)
        if (! $tenant && auth()->check()) {
            $tenant = auth()->user()->tenant;
        }

        // 3. Set the current tenant in the service container
        if ($tenant) {
            app()->instance('current_tenant', $tenant);
            app()->instance('current_tenant_id', $tenant->id);
            
            // Share with all views
            view()->share('tenant', $tenant);
            view()->share('site', $tenant->site);
        }

        return $next($request);
    }
}
