<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TeacherAuthController extends Controller
{
    /**
     * Menampilkan halaman login khusus guru.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isGuru()) {
            return redirect()->route('guru.dashboard');
        }

        return view('auth.guru-login');
    }

    /**
     * Memproses autentikasi login guru (username atau email + password + role guru).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email guru wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        $remember = $request->boolean('remember');

        // Cari user berdasarkan username atau email
        $user = User::where('username', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        // Verifikasi kecocokan akun dan password hash
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Username/email atau password guru yang dimasukkan salah.',
                ]);
        }

        // Pastikan siswa tidak bisa masuk melalui halaman Login Guru
        if (!$user->isGuru()) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Akses ditolak. Akun siswa tidak dapat masuk melalui Portal Guru.',
                ]);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('guru.dashboard'));
    }

    /**
     * Memproses logout guru.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('guru.login')->with('status', 'Anda telah berhasil keluar dari Portal Guru.');
    }
}
