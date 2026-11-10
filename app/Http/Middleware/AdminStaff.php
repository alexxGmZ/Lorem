<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminStaff
{
    /**
     * Restrict the request to Admin and Staff users.
     *
     * Guests are left to the `auth` middleware; anyone else without an
     * Admin or Staff role receives a 403.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $role = $request->user()?->userRole?->role;

        if (! in_array($role, ['Admin', 'Staff'], true)) {
            abort(403);
        }

        return $next($request);
    }
}
