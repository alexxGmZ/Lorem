<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminStaff
{
    /**
     * Restrict the request to the roles passed as a pipe-separated string.
     *
     * Guests are left to the `auth` middleware. Authenticated users without
     * one of the allowed roles are silently sent back to the page they came
     * from (falling back to home) instead of seeing a 403 page.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $roles  Allowed role names, e.g. "Admin|Staff"
     */
    public function handle(Request $request, Closure $next, string $roles = ''): Response
    {
        $allowedRoles = array_filter(array_map('trim', explode('|', $roles)));
        $role = $request->user()?->userRole?->role;

        if (! in_array($role, $allowedRoles, true)) {
            return redirect()->back(fallback: route('home'));
        }

        return $next($request);
    }
}
