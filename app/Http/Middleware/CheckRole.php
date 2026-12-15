<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = Auth::user();

        if (!$user || !$user->is_active || !$user->role || !$user->role->is_active) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Akses ditolak atau akun/role tidak aktif.']);
        }

        if (!empty($roles) && !in_array($user->role->slug, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
