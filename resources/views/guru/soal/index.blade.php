<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Soal &amp; Kunci Jawaban &mdash; Theater Director</title>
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

    @include('guru.partials.sidebar', ['activeGuruMenu' => 'soal'])

    <div class="flex-1 flex flex-col min-w-0">

        <header class="bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-theater text-lg md:text-2xl font-bold tracking-wider text-white uppercase">
                    KELOLA SOAL MISI 1&ndash;4
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Atur pertanyaan, kunci jawaban, bobot poin, dan feedback tiap misi permainan.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#151e30] border border-slate-700/90 text-slate-200 text-xs font-semibold shadow">
                <span class="text-[#f2c95c]">{{ $questions->count() }}</span>
                <span>Paket Misi Tersedia</span>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

            @if (session('status'))
                <div class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 text-xs md:text-sm">
                    {{ session('status') }}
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

            <!-- Tab Pemilih Misi 1 - 4 -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($questions as $q)
                    @php $isActiveTab = ($activeQuestion->mission_number === $q->mission_number); @endphp
                    <a href="{{ route('guru.soal.index', ['misi' => $q->mission_number]) }}"
                       class="rounded-xl p-4 border transition flex flex-col justify-between
                       {{ $isActiveTab ? 'bg-[#1a2438] border-[#f2c95c] shadow-[0_0_18px_rgba(242,201,92,0.14)]' : 'bg-[#111927] border-slate-800 hover:border-slate-600' }}">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-xs font-bold uppercase {{ $isActiveTab ? 'text-[#f2c95c]' : 'text-slate-300' }}">
                                Misi {{ $q->mission_number }}
                            </span>
                            <span class="px-2 py-0.5 rounded bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[10px] font-bold">
                                Kunci: {{ $q->correct_option }}
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400">
                            Bobot: <strong class="text-white">{{ $q->points }} pts</strong> &bull; {{ count($q->options_data ?? []) }} opsi
                        </p>
                    </a>
                @endforeach
            </div>

            <!-- Form Pengaturan Soal & Kunci Jawaban Misi Aktif -->
            @if ($activeQuestion)
                <form action="{{ route('guru.soal.update', $activeQuestion) }}" method="POST"
                      class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 shadow-xl space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#f2c95c]"></span>
                            <h2 class="text-xs md:text-sm font-bold tracking-wider uppercase text-white">
                                PENGATURAN SOAL &mdash; MISI {{ $activeQuestion->mission_number }}
                            </h2>
                        </div>
                        <span class="text-xs text-slate-400">
                            Perubahan langsung berlaku untuk sesi permainan siswa berikutnya.
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-6">
                            <label for="title" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Judul Misi / Topik <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" id="title" name="title" required
                                   value="{{ old('title', $activeQuestion->title) }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                        </div>

                        <div class="md:col-span-3">
                            <label for="correct_option" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Kunci Jawaban Benar <span class="text-rose-400">*</span>
                            </label>
                            <select id="correct_option" name="correct_option" required
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                                @php $currentCorrect = old('correct_option', $activeQuestion->correct_option); @endphp
                                @foreach (($activeQuestion->options_data ?? []) as $code => $opt)
                                    <option value="{{ $code }}" {{ $currentCorrect === $code ? 'selected' : '' }}>
                                        {{ $code }} &mdash; {{ $opt['name'] ?? ($opt['title'] ?? $code) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label for="points" class="block text-xs font-semibold text-slate-200 mb-1.5">
                                Bobot Poin Jawaban Benar <span class="text-rose-400">*</span>
                            </label>
                            <input type="number" id="points" name="points" required min="10" max="1000" step="10"
                                   value="{{ old('points', $activeQuestion->points) }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white focus:outline-none focus:border-[#f2c95c]">
                        </div>
                    </div>

                    <div>
                        <label for="question_text" class="block text-xs font-semibold text-slate-200 mb-1.5">
                            Teks Pertanyaan Soal <span class="text-rose-400">*</span>
                        </label>
                        <textarea id="question_text" name="question_text" rows="3" required
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#1b263b] border border-slate-700/80 text-sm text-white focus:outline-none focus:border-[#f2c95c]">{{ old('question_text', $activeQuestion->question_text) }}</textarea>
                    </div>

                    <!-- Daftar Opsi Jawaban & Feedback -->
                    <div class="space-y-3">
                        <h3 class="text-xs font-bold tracking-wider uppercase text-slate-300">
                            OPSI JAWABAN &amp; PESAN FEEDBACK SISWA
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach (($activeQuestion->options_data ?? []) as $code => $opt)
                                @php
                                    $displayLabel = $opt['name'] ?? ($opt['title'] ?? $code);
                                    $isKey = ($currentCorrect === $code);
                                @endphp
                                <div class="rounded-xl bg-[#0d1422] border {{ $isKey ? 'border-emerald-500/45' : 'border-slate-800' }} p-4 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-xs font-bold text-[#f2c95c]">Opsi {{ $code }}</span>
                                        @if ($isKey)
                                            <span class="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 text-[10px] font-bold">
                                                Kunci Jawaban Aktif
                                            </span>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Label Pilihan</label>
                                        <input type="text" name="option_labels[{{ $code }}]"
                                               value="{{ old("option_labels.{$code}", $displayLabel) }}"
                                               class="w-full px-3 py-2 rounded-lg bg-[#151e30] border border-slate-700/80 text-xs text-white focus:outline-none focus:border-[#f2c95c]">
                                    </div>

                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Pesan Feedback</label>
                                        <textarea name="option_feedback_messages[{{ $code }}]" rows="2"
                                                  class="w-full px-3 py-2 rounded-lg bg-[#151e30] border border-slate-700/80 text-xs text-slate-200 focus:outline-none focus:border-[#f2c95c]">{{ old("option_feedback_messages.{$code}", $opt['feedback_message'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="py-3 px-6 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition cursor-pointer">
                            Simpan Perubahan Soal Misi {{ $activeQuestion->mission_number }}
                        </button>
                    </div>
                </form>
            @endif

        </main>
    </div>
</body>
</html>
