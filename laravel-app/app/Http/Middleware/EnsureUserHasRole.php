<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Restrict access to authenticated users holding one of the allowed SOC roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || (!empty($roles) && !in_array($user->role, $roles, true))) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'error' => 'Akses ditolak. Tindakan ini hanya diizinkan untuk Lead SOC (Admin).'
                ], 403);
            }

            return back()->withErrors([
                'access' => 'Akses ditolak: Anda login sebagai ' . ($user?->roleLabel() ?? 'Guest') . '. Perubahan sensitif hanya diizinkan untuk Lead SOC (Admin).'
            ]);
        }

        return $next($request);
    }
}
