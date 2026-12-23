<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureDashboardAccess
{
    /**
     * Only logged-in users can enter the dashboard.
     * Guests get a 404 page.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            abort(404);
        }

        return $next($request);
    }
}
