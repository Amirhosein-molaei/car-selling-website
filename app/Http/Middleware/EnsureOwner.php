<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwner
{
    /**
     * Only the site owner can give or take super admin permission.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() || ! Auth::user()->isOwner()) {
            abort(403, 'این بخش فقط برای مالک سایت است.');
        }

        return $next($request);
    }
}
