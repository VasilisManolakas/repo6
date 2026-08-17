<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = $request->header('X-Tenant') ?? $request->route('tenant');
        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
