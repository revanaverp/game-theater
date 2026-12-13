<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Akhir — Theater Director</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#080a0f] text-slate-100 flex items-center justify-center p-6">
    <div class="max-w-lg w-full rounded-2xl bg-[#111927] border border-emerald-400/40 p-8 shadow-2xl text-center">
        <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs font-semibold mb-4">
            Seluruh Misi (1–4) Selesai — Halaman Hasil Akhir Terbuka
        </span>

        <h1 class="text-2xl font-bold text-white mb-2">
            SELAMAT, SUTRADARA {{ strtoupper($user->name) }}!
        </h1>
        <p class="text-sm text-slate-400 mb-6 leading-relaxed">
            Kamu telah menyelesaikan seluruh rangkaian Misi 1 sampai Misi 4 pada Sesi #{{ $session->session_number }} dengan total skor <strong class="text-amber-300">{{ $session->total_score }} pts</strong> dan akurasi <strong class="text-emerald-300">{{ $session->accuracy_percentage }}%</strong>. Halaman Hasil Akhir &amp; Refleksi lengkap akan dibangun pada tahap berikutnya.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('siswa.misi4') }}"
               class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-xs uppercase tracking-wider transition">
                ← Kembali ke Misi 4
            </a>
            <a href="{{ route('siswa.dashboard') }}"
               class="px-5 py-3 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition">
                Ke Dashboard Siswa
            </a>
        </div>
    </div>
</body>
</html>
