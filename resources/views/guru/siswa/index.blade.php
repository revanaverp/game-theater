<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa Terdaftar &mdash; Di Balik Tirai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-theater { font-family: 'Cinzel', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="font-sans-ui min-h-screen bg-[#080a0f] text-slate-100 flex flex-col md:flex-row selection:bg-amber-400 selection:text-slate-950">

    <!-- SIDEBAR PORTAL GURU -->
    @include('guru.partials.sidebar', ['activeMenu' => 'siswa'])

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- HEADER -->
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-[#f2c95c] uppercase">
                    DATA SISWA TERDAFTAR
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Daftar akun siswa yang telah mendaftar mandiri. Anda dapat mengedit profil/kelas atau menghapus akun siswa.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#151e30] border border-slate-700/90 text-slate-200 text-xs font-semibold shadow">
                <span class="text-[#f2c95c]">{{ $students->count() }}</span>
                <span>Siswa Terdaftar</span>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- NOTIFIKASI BERHASIL -->
            @if (session('status'))
                <div class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 text-xs md:text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <!-- NOTIFIKASI ERROR VALIDASI -->
            @if ($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs md:text-sm">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>&bull; {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

                <!-- PANEL EDIT SISWA (MUNCUL HANYA SAAT TOMBOL EDIT DIKLIK) -->
                @if ($editingStudent)
                    <div class="xl:col-span-4 rounded-2xl bg-[#111927] border border-amber-400/40 p-6 shadow-xl">
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                                <h2 class="text-xs font-bold tracking-wider uppercase text-[#f2c95c]">
                                    EDIT DATA SISWA
                                </h2>
                            </div>
                            <a href="{{ route('guru.siswa.index', ['q' => $search, 'kelas' => $kelasFilter]) }}"
                               class="text-xs text-slate-400 hover:text-amber-300 transition">
                                Batal &times;
                            </a>
                        </div>

                        <form action="{{ route('guru.siswa.update', $editingStudent) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="name" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                    Nama Lengkap <span class="text-rose-400">*</span>
                                </label>
                                <input type="text" id="name" name="name" required
                                       value="{{ old('name', $editingStudent->name) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                            </div>

                            <div>
                                <label for="username" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                    Username Login <span class="text-rose-400">*</span>
                                </label>
                                <input type="text" id="username" name="username" required
                                       value="{{ old('username', $editingStudent->username) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                            </div>

                            <div>
                                <label for="kelas" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                    Kelas
                                </label>
                                <input type="text" id="kelas" name="kelas"
                                       value="{{ old('kelas', $editingStudent->kelas) }}"
                                       placeholder="Contoh: IX-A"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c]">
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                    Email
                                </label>
                                <input type="email" id="email" name="email"
                                       value="{{ old('email', $editingStudent->email) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                            </div>

                            <div>
                                <label for="password" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                    Reset Password Baru (Opsional)
                                </label>
                                <input type="password" id="password" name="password"
                                       placeholder="Kosongkan jika tidak diganti"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c]">
                            </div>

                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition cursor-pointer">
                                Simpan Perubahan Siswa
                            </button>
                        </form>
                    </div>
                @endif

                <!-- TABEL DAFTAR AKUN SISWA (LEBAR PENUH 12 KOLOM SAAT TIDAK SEDANG EDIT, 8 KOLOM SAAT EDIT) -->
                <div class="{{ $editingStudent ? 'xl:col-span-8' : 'xl:col-span-12' }} rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <h2 class="font-theater text-xs md:text-sm font-bold tracking-wider uppercase text-[#f2c95c]">
                                DAFTAR SISWA YANG LOGIN &amp; TERDAFTAR
                            </h2>
                        </div>

                        <!-- Filter Pencarian & Kelas -->
                        <form action="{{ route('guru.siswa.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                            <select name="kelas"
                                    class="px-3 py-2 rounded-lg bg-[#182236] border border-slate-700 text-xs text-slate-200 focus:outline-none focus:border-[#f2c95c]">
                                <option value="">Semua Kelas</option>
                                @foreach ($kelasList as $k)
                                    <option value="{{ $k }}" {{ $kelasFilter === $k ? 'selected' : '' }}>{{ $k }}</option>
                                @endforeach
                            </select>

                            <input type="text" name="q" value="{{ $search }}"
                                   placeholder="Cari nama / username..."
                                   class="px-3 py-2 rounded-lg bg-[#182236] border border-slate-700 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-[#f2c95c]">

                            <button type="submit"
                                    class="px-3.5 py-2 rounded-lg bg-[#f2c95c] hover:bg-[#fae082] text-slate-950 font-bold text-xs transition cursor-pointer">
                                Cari
                            </button>

                            @if ($search !== '' || $kelasFilter !== '')
                                <a href="{{ route('guru.siswa.index') }}"
                                   class="px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 transition">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-[11px] font-bold tracking-wider uppercase text-slate-400">
                                    <th class="py-3 pr-3">NAMA SISWA</th>
                                    <th class="py-3 px-3">USERNAME</th>
                                    <th class="py-3 px-3">KELAS</th>
                                    <th class="py-3 px-3">AKTIVITAS KARYA</th>
                                    <th class="py-3 px-3">TERDAFTAR PADA</th>
                                    <th class="py-3 pl-3 text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/70 text-xs md:text-sm">
                                @forelse ($students as $student)
                                    <tr class="hover:bg-[#162033]/70 transition {{ $editingStudent?->id === $student->id ? 'bg-amber-400/5' : '' }}">
                                        <td class="py-3.5 pr-3">
                                            <div class="font-semibold text-white">{{ $student->name }}</div>
                                            <div class="text-[11px] text-slate-400">{{ $student->email }}</div>
                                        </td>
                                        <td class="py-3.5 px-3 font-mono text-xs text-[#f2c95c]">
                                            {{ $student->username }}
                                        </td>
                                        <td class="py-3.5 px-3 text-slate-300 text-xs">
                                            {{ $student->kelas ?: 'Belum Diatur' }}
                                        </td>
                                        <td class="py-3.5 px-3 text-xs text-slate-400 whitespace-nowrap">
                                            {{ $student->game_sessions_count }} rancangan &bull; {{ $student->reflections_count }} refleksi
                                        </td>
                                        <td class="py-3.5 px-3 text-xs text-slate-400 whitespace-nowrap">
                                            {{ $student->created_at?->format('d M Y') }}
                                        </td>
                                        <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <a href="{{ route('guru.siswa.index', ['edit' => $student->id, 'q' => $search, 'kelas' => $kelasFilter]) }}"
                                                   class="px-3 py-1.5 rounded-lg bg-[#182236] hover:bg-amber-400/15 border border-slate-700 hover:border-amber-400/50 text-xs font-medium text-slate-200 hover:text-[#f2c95c] transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('guru.siswa.destroy', $student) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Hapus akun siswa {{ addslashes($student->name) }} beserta seluruh data rancangannya?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/25 border border-rose-500/30 text-xs font-medium text-rose-300 transition cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                            Belum ada siswa yang mendaftar atau cocok dengan filter pencarian.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>
