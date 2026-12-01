<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    /**
     * Ensure the authenticated user has admin access before entering /admin routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Please sign in to access the Divine Astrology Admin Panel.');
        }

        $user = Auth::user();

        // Supports either an explicit is_admin flag or role-based access once Phase 2 models are active.
        $hasAdminAccess = (bool) ($user->is_admin ?? false)
            || (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['super-admin', 'admin', 'manager', 'staff']));

        if (! $hasAdminAccess) {
            abort(403, 'Unauthorized: Admin access required.');
        }

        return $next($request);
    }
}
