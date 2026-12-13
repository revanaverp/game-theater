<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refleksi Pembelajaran — Theater Director</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#080a0f] text-slate-100 flex items-center justify-center p-6">
    <div class="max-w-lg w-full rounded-2xl bg-[#111927] border border-amber-400/40 p-8 shadow-2xl text-center">
        <span class="inline-block px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs font-semibold mb-4">
            Akses Halaman Refleksi Terbuka
        </span>

        <h1 class="text-2xl font-bold text-white mb-2">
            REFLEKSI PEMBELAJARAN STEAM
        </h1>
        <p class="text-sm text-slate-400 mb-6 leading-relaxed">
            Halo <span class="text-amber-300 font-semibold">{{ $user->name }}</span>! Hasil akhir pertunjukanmu (<strong class="text-amber-300">{{ $session->total_score }} / 400 Poin</strong>) sudah tercatat. Halaman formulir Refleksi Pembelajaran akan kita implementasikan pada tahap berikutnya.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('siswa.hasil') }}"
               class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-xs uppercase tracking-wider transition">
                ← Kembali ke Hasil Akhir
            </a>
            <a href="{{ route('siswa.dashboard') }}"
               class="px-5 py-3 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition">
                Ke Dashboard Siswa
            </a>
        </div>
    </div>
</body>
</html>
