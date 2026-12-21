<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminType
{
    public function handle(Request $request, Closure $next, string $type): Response
    {
        $user = auth()->user();

        // Super Admin tetap boleh mengakses semua fitur admin.
        if ($user && $user->role === 'super_admin') {
            return $next($request);
        }

        if (
            !$user ||
            $user->role !== 'admin' ||
            $user->admin_type !== $type
        ) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
