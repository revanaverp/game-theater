<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $kelasFilter = trim((string) $request->input('kelas', ''));

        $baseQuery = User::where('role', 'siswa')
            ->withCount(['gameSessions', 'reflections']);

        $kelasList = User::where('role', 'siswa')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $students = (clone $baseQuery)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($kelasFilter !== '', function ($query) use ($kelasFilter) {
                $query->where('kelas', $kelasFilter);
            })
            ->orderBy('name')
            ->get();

        $editingStudent = null;
        if ($request->filled('edit')) {
            $editingStudent = User::where('role', 'siswa')->find($request->integer('edit'));
        }

        return view('guru.siswa.index', [
            'students' => $students,
            'kelasList' => $kelasList,
            'search' => $search,
            'kelasFilter' => $kelasFilter,
            'editingStudent' => $editingStudent,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap siswa wajib diisi.',
            'username.required' => 'Username siswa wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan akun lain.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'password.required' => 'Password awal siswa wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $email = !empty($validated['email'])
            ? trim($validated['email'])
            : strtolower(trim($validated['username'])) . '@siswa.theater.local';

        User::create([
            'name' => trim($validated['name']),
            'username' => trim($validated['username']),
            'email' => $email,
            'role' => 'siswa',
            'kelas' => !empty($validated['kelas']) ? trim($validated['kelas']) : null,
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('guru.siswa.index')
            ->with('status', 'Akun siswa "' . trim($validated['name']) . '" berhasil ditambahkan.');
    }

    public function update(Request $request, User $siswa): RedirectResponse
    {
        if (!$siswa->isSiswa()) {
            return redirect()
                ->route('guru.siswa.index')
                ->withErrors(['siswa' => 'Data yang dipilih bukan akun siswa.']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($siswa->id)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($siswa->id)],
            'kelas' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap siswa wajib diisi.',
            'username.required' => 'Username siswa wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan akun lain.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'username' => trim($validated['username']),
            'email' => !empty($validated['email']) ? trim($validated['email']) : $siswa->email,
            'kelas' => !empty($validated['kelas']) ? trim($validated['kelas']) : null,
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $siswa->update($payload);

        return redirect()
            ->route('guru.siswa.index')
            ->with('status', 'Data siswa "' . $siswa->name . '" berhasil diperbarui.');
    }

    public function destroy(User $siswa): RedirectResponse
    {
        if (!$siswa->isSiswa()) {
            return redirect()
                ->route('guru.siswa.index')
                ->withErrors(['siswa' => 'Hanya akun siswa yang dapat dihapus dari menu ini.']);
        }

        $studentName = $siswa->name;
        $siswa->delete();

        return redirect()
            ->route('guru.siswa.index')
            ->with('status', 'Akun siswa "' . $studentName . '" telah dihapus.');
    }
}
