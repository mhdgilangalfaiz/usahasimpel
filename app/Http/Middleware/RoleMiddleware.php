<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Cek apakah user memiliki role yang sesuai.
     * Contoh penggunaan di route: middleware('role:seller')
     */
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles)) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
        }

        if ($user->status === 'banned') {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda telah diblokir. Hubungi admin.');
        }

        return $next($request);
    }
}
