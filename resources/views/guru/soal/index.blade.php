<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Skenario Misi &mdash; Portal Guru Di Balik Tirai</title>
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

    <!-- SIDEBAR GURU -->
    @include('guru.partials.sidebar', ['activeMenu' => 'soal'])

    <div class="flex-1 flex flex-col min-w-0">

        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white">
                    KELOLA BRIEF SKENARIO MISI
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Atur instruksi tantangan kreatif untuk setiap tahap kustomisasi panggung siswa (mode bebas tanpa skor otomatis).
                </p>
            </div>

            <span class="px-3.5 py-1.5 rounded-full bg-amber-400/10 border border-amber-400/35 text-[#f2c95c] text-xs font-semibold">
                Mode Proyek Kreatif &bull; Penilaian Manual Guru
            </span>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            @if (session('status'))
                <div class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 text-xs md:text-sm">
                    &check; {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs md:text-sm">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>&bull; {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach ($briefs as $brief)
                    <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-amber-400/15 text-[#f2c95c] text-xs font-bold">
                                TAHAP MISI {{ $brief->mission_number }}
                            </span>
                            <span class="text-[11px] text-slate-400">
                                Diperbarui: {{ $brief->updated_at?->format('d M Y H:i') }}
                            </span>
                        </div>

                        <form action="{{ route('guru.soal.update', $brief) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-semibold text-slate-200 mb-1.5">
                                    Judul Misi
                                </label>
                                <input type="text" name="title" required
                                       value="{{ old('title', $brief->title) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#151e30] border border-slate-700 text-xs md:text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-200 mb-1.5">
                                    Instruksi / Brief Skenario untuk Siswa
                                </label>
                                <textarea name="question_text" rows="4" required
                                          class="w-full px-3.5 py-2.5 rounded-xl bg-[#151e30] border border-slate-700 text-xs md:text-sm text-white focus:outline-none focus:border-[#f2c95c] leading-relaxed">{{ old('question_text', $brief->question_text) }}</textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition cursor-pointer">
                                SIMPAN BRIEF MISI {{ $brief->mission_number }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

        </main>
    </div>

</body>
</html>
