<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentAuthController extends Controller
{
    /**
     * Menampilkan halaman login siswa.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isSiswa()) {
            return redirect()->route('siswa.dashboard');
        }

        return view('auth.siswa-login');
    }

    /**
     * Memproses autentikasi login siswa.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        $remember = $request->boolean('remember');

        $user = User::where('username', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Username/email atau password yang kamu masukkan salah.',
                ]);
        }

        if (!$user->isSiswa()) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Akun ini bukan akun siswa. Silakan gunakan Portal Guru.',
                ]);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('siswa.dashboard'));
    }

    /**
     * Menampilkan halaman pendaftaran (register) akun siswa.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isSiswa()) {
            return redirect()->route('siswa.dashboard');
        }

        return view('auth.siswa-register');
    }

    /**
     * Memproses pendaftaran akun siswa baru ke database.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan, silakan pilih yang lain.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $username = trim($validated['username']);
        $email = !empty($validated['email'])
            ? trim($validated['email'])
            : strtolower($username) . '@siswa.theater.local';

        $user = User::create([
            'name' => trim($validated['name']),
            'username' => $username,
            'email' => $email,
            'role' => 'siswa',
            'kelas' => !empty($validated['kelas']) ? trim($validated['kelas']) : null,
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('siswa.dashboard')->with('info', 'Selamat datang di panggung, ' . $user->name . '! Akunmu berhasil didaftarkan.');
    }

    /**
     * Memproses logout siswa.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('siswa.login')->with('status', 'Kamu telah berhasil keluar dari panggung.');
    }
}
