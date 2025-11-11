<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{
    /**
     * Handle an incoming request.
     * Accepts a comma-separated list of roles, e.g. "manager,owner"
     */
    public function handle(Request $request, Closure $next, string $roles = null)
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        if (empty($roles)) {
            return $next($request);
        }

        $allowed = array_map('trim', explode(',', $roles));

        if (in_array($user->role, $allowed, true)) {
            return $next($request);
        }

        // Allow owner to bypass role checks always
        if ($user->role === 'owner') {
            return $next($request);
        }

        abort(403);
    }
}
