<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} &mdash; Theater Director</title>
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

    @include('guru.partials.sidebar', ['activeGuruMenu' => $activeMenu])

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex items-center justify-between gap-4">
            <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white uppercase">
                {{ $pageTitle }}
            </h1>
            <span class="px-4 py-1.5 rounded-full bg-[#151e30] border border-slate-700/90 text-xs font-semibold text-slate-200">
                {{ Auth::user()->name }}
            </span>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-4xl w-full mx-auto flex items-center justify-center">
            <div class="w-full rounded-2xl bg-[#111927] border border-amber-400/30 p-8 text-center shadow-xl">
                <span class="inline-block px-3.5 py-1 rounded-full bg-amber-400/10 border border-amber-400/30 text-[#f2c95c] text-xs font-semibold mb-4">
                    Tahap Berikutnya
                </span>
                <h2 class="text-xl font-bold text-white mb-2">{{ $pageTitle }}</h2>
                <p class="text-sm text-slate-400 mb-6">{{ $pageDesc }}</p>
                <a href="{{ route('guru.dashboard') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition">
                    <span>&larr; Kembali ke Dashboard Guru</span>
                </a>
            </div>
        </main>
    </div>
</body>
</html>
