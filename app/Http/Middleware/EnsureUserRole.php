<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->guest(route('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $user = Auth::user();

        // If roles are passed like "admin,manager" in one string or multiple params
        $flattenedRoles = [];
        foreach ($roles as $r) {
            foreach (explode(',', $r) as $sub) {
                $trimmed = trim($sub);
                if ($trimmed !== '') {
                    $flattenedRoles[] = $trimmed;
                }
            }
        }

        if (empty($flattenedRoles)) {
            return $next($request);
        }

        if (! $user->hasRole($flattenedRoles)) {
            abort(403, 'Akses tidak diizinkan. Peran akun Anda ('.($user->role?->nama_role ?? 'Tanpa Peran').') tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
