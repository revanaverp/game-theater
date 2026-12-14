<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kelasFilter = trim((string) $request->query('kelas', ''));
        $editId = $request->query('edit');

        $kelasList = User::where('role', 'siswa')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $query = User::where('role', 'siswa')
            ->withCount(['gameSessions', 'reflections'])
            ->orderBy('kelas')
            ->orderBy('name');

        if ($kelasFilter !== '') {
            $query->where('kelas', $kelasFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $query->get();

        $editingStudent = null;
        if ($editId) {
            $editingStudent = User::where('role', 'siswa')->find($editId);
        }

        return view('guru.siswa.index', [
            'students' => $students,
            'kelasList' => $kelasList,
            'search' => $search,
            'kelasFilter' => $kelasFilter,
            'editingStudent' => $editingStudent,
        ]);
    }

    public function update(Request $request, User $siswa): RedirectResponse
    {
        abort_unless($siswa->role === 'siswa', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($siswa->id)],
            'kelas' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($siswa->id)],
            'password' => ['nullable', 'string', 'min:6', 'max:100'],
        ], [
            'name.required' => 'Nama lengkap siswa wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah digunakan akun lain.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $username = strtolower(trim($validated['username']));
        $updateData = [
            'name' => trim($validated['name']),
            'username' => $username,
            'kelas' => !empty($validated['kelas']) ? trim($validated['kelas']) : null,
            'email' => !empty($validated['email']) ? strtolower(trim($validated['email'])) : $siswa->email,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $siswa->update($updateData);

        return redirect()->route('guru.siswa.index')
            ->with('status', "Data siswa {$siswa->name} berhasil diperbarui.");
    }

    public function destroy(User $siswa): RedirectResponse
    {
        abort_unless($siswa->role === 'siswa', 404);

        $nama = $siswa->name;
        $siswa->delete();

        return redirect()->route('guru.siswa.index')
            ->with('status', "Akun siswa {$nama} berhasil dihapus.");
    }
}
