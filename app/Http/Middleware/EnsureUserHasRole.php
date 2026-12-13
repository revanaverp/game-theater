<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $loginRoute = $role === 'guru' ? 'guru.login' : 'siswa.login';

        if (!Auth::check()) {
            return redirect()->route($loginRoute)->withErrors([
                'login' => 'Silakan login terlebih dahulu.',
            ]);
        }

        if (Auth::user()->role !== $role) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route($loginRoute)->withErrors([
                'login' => 'Akses ditolak. Halaman ini khusus untuk ' . ucfirst($role) . '.',
            ]);
        }

        return $next($request);
    }
}
