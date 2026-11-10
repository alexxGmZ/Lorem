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
     * Guests are left to the `auth` middleware. Authenticated users without
     * an Admin or Staff role are silently sent back to the page they came
     * from (falling back to home) instead of seeing a 403 page.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $role = $request->user()?->userRole?->role;

        if (! in_array($role, ['Admin', 'Staff'], true)) {
            return redirect()->back(fallback: route('home'));
        }

        return $next($request);
    }
}
