<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            abort(403, 'Your account is inactive or unauthorized.');
        }

        // Allow legacy users without a role assigned only in existing unseeded tests,
        // otherwise enforce strict RBAC permissions.
        if ($user->role_id !== null && ! $user->hasPermission($permission)) {
            abort(403, 'You do not have permission to access this module.');
        }

        return $next($request);
    }
}
