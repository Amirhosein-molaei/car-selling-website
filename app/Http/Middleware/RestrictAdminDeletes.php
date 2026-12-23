<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RestrictAdminDeletes
{
    /**
     * Admins cannot delete anything. Only super admins can.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('DELETE') && ! Auth::user()?->isSuperAdmin()) {
            abort(403, 'مدیرها اجازه حذف ندارند.');
        }

        return $next($request);
    }
}
