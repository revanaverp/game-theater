<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refleksi Pembelajaran — Theater Director</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-theater { font-family: 'Cinzel', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="font-sans-ui min-h-screen bg-[#080a0f] text-slate-100 flex flex-col md:flex-row selection:bg-amber-400 selection:text-slate-950">

    @php
        $isSubmitted = !is_null($existingReflection);
    @endphp

    @include('siswa.partials.sidebar', ['activeMenu' => 'hasil'])

    <!-- KONTEN UTAMA KANAN -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER BAR -->
        <header class="min-h-[80px] bg-[#0b101b]/95 border-b border-slate-800/80 px-6 md:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="font-theater text-lg md:text-xl font-bold tracking-wider text-[#f2c95c]">
                THEATER DIRECTOR
            </a>

            <!-- Kanan Header: Kembali ke Nilai Akhir & Badge Nilai Akhir -->
            <div class="flex items-center gap-4">
                <a href="{{ route('siswa.hasil') }}"
                   class="text-xs font-medium text-slate-300 hover:text-[#f2c95c] transition flex items-center gap-1.5">
                    <span>←</span>
                    <span>Kembali ke Nilai Akhir</span>
                </a>

                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#151e30] border border-amber-400/40 text-amber-300 font-bold text-xs">
                    <span class="text-amber-400">✪</span>
                    <span>NILAI AKHIR: {{ $finalGrade }} / 100</span>
                </div>
            </div>
        </header>

        <!-- MAIN WORKSPACE REFLEKSI PEMBELAJARAN -->
        <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto">

            <!-- NOTIFIKASI BERHASIL DIKIRIM -->
            @if (session('reflection_saved'))
                <div class="mb-5 rounded-2xl bg-emerald-500/15 border border-emerald-400/50 p-4 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-lg">
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-400 text-slate-950 flex items-center justify-center text-xs font-extrabold shrink-0 mt-0.5">✓</span>
                        <div>
                            <h3 class="text-sm font-bold text-emerald-300">
                                {{ session('reflection_saved') }}
                            </h3>
                            <p class="text-xs text-emerald-100/90 mt-0.5">
                                Jawaban refleksi Sesi #{{ $session->session_number }} atas nama <strong>{{ $user->name }}</strong> telah terkunci dan tercatat di sistem.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('siswa.dashboard') }}"
                       class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs uppercase tracking-wider shadow transition shrink-0 text-center">
                        Kembali ke Dashboard Siswa →
                    </a>
                </div>
            @endif

            @if (session('info'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-sky-500/10 border border-sky-400/40 text-sky-200 text-xs md:text-sm flex items-center gap-2.5">
                    <span>ℹ️</span>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- CONTAINER UTAMA REFLEKSI PEMBELAJARAN -->
            <div class="rounded-2xl bg-[#111927] border border-slate-800/90 p-6 md:p-8 shadow-xl">

                <!-- Header Judul Refleksi & Counter Terisi -->
                <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/10 border border-amber-400/35 text-[#f2c95c] text-[10px] font-bold uppercase tracking-widest mb-2.5">
                            <span>◈</span>
                            <span>CATATAN PENYUTRADARAAN STEAM</span>
                        </span>
                        <h1 class="font-theater text-xl md:text-2xl font-bold tracking-wide text-white">
                            REFLEKSI PEMBELAJARAN
                        </h1>
                        <p class="text-xs md:text-sm text-slate-300 mt-1">
                            Tuliskan sendiri alasan di balik setiap keputusan yang kamu pilih pada Misi 1 hingga Misi 4 untuk dikirimkan kepada guru.
                        </p>
                    </div>

                    <!-- Indikator Progres Terisi -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0d1422] border border-slate-800 text-xs font-bold text-slate-200">
                        <span class="text-amber-400">✎</span>
                        <span id="filledCounter">{{ $isSubmitted ? '4 / 4 Terisi' : '0 / 4 Terisi' }}</span>
                    </div>
                </div>

                <!-- Alert Validasi Error jika ada textarea kosong -->
                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-rose-500/10 border border-rose-500/40 p-4 text-xs text-rose-300 space-y-1">
                        <div class="font-bold text-rose-200">Mohon lengkapi seluruh kolom refleksi sebelum mengirim:</div>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM REFLEKSI 4 MISI (GRID 2x2) -->
                <form action="{{ route('siswa.refleksi.submit') }}" method="POST" id="reflectionForm">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
                        @foreach ($reflectionCards as $card)
                            @php
                                $fieldName = $card['field'];
                                $fieldValue = $isSubmitted ? $card['saved_text'] : old($fieldName, '');
                            @endphp

                            <div class="rounded-2xl bg-[#151e30] border border-slate-800/90 p-5 flex flex-col justify-between">
                                <div>
                                    <!-- Baris Tag Misi, STEAM & Pilihan Siswa -->
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-400/10 border border-amber-400/40 text-[#f2c95c] text-[10px] font-bold">
                                                {{ $card['badge_label'] }}
                                            </span>
                                            <span class="text-[11px] font-medium text-slate-400">
                                                {{ $card['steam_tag'] }}
                                            </span>
                                        </div>

                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-emerald-300 text-[10px] font-semibold">
                                            <span>{{ $card['choice_badge'] }}</span>
                                            <span>✓</span>
                                        </span>
                                    </div>

                                    <!-- Judul Misi & Pertanyaan Refleksi -->
                                    <h2 class="font-theater text-xs md:text-sm font-bold tracking-wider text-[#f2c95c] mb-1.5">
                                        {{ $card['title'] }}
                                    </h2>
                                    <p class="text-xs text-slate-200 leading-relaxed mb-3.5">
                                        {{ $card['question'] }}
                                    </p>

                                    <!-- Textarea Jawaban Siswa -->
                                    <textarea
                                        name="{{ $fieldName }}"
                                        id="{{ $fieldName }}"
                                        rows="4"
                                        maxlength="300"
                                        {{ $isSubmitted ? 'readonly' : 'required' }}
                                        placeholder="{{ $card['placeholder'] }}"
                                        class="reflection-input w-full rounded-xl bg-[#0b101b] border {{ $errors->has($fieldName) ? 'border-rose-500' : 'border-slate-700/80' }} focus:border-[#f2c95c] focus:outline-none p-3.5 text-xs text-slate-100 placeholder-slate-500 leading-relaxed resize-none transition {{ $isSubmitted ? 'opacity-90 cursor-default' : '' }}">{{ $fieldValue }}</textarea>
                                </div>

                                <!-- Footer Kartu: Wajib Diisi & Counter Karakter -->
                                <div class="flex items-center justify-between text-[11px] mt-2.5">
                                    <span class="{{ $isSubmitted ? 'text-emerald-400 font-medium' : 'text-slate-400' }}">
                                        {{ $isSubmitted ? '✓ Tersimpan' : 'Wajib diisi' }}
                                    </span>
                                    <span class="char-counter text-slate-400" data-target="{{ $fieldName }}">
                                        {{ mb_strlen($fieldValue) }} / 300 karakter
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- FOOTER FORM: CATATAN & TOMBOL AKSI -->
                    <div class="pt-4 border-t border-slate-800/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-2 text-xs text-slate-400">
                            <span class="text-amber-400">💡</span>
                            <span>
                                {{ $isSubmitted
                                    ? 'Refleksi pada sesi ini sudah terkirim dan terkunci agar tidak terjadi pengiriman ganda.'
                                    : 'Pastikan keempat kolom refleksi telah diisi dengan bahasamu sendiri sebelum dikirim ke guru.' }}
                            </span>
                        </div>

                        @if ($isSubmitted)
                            <a href="{{ route('siswa.dashboard') }}"
                               class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition inline-flex items-center justify-center gap-2 shrink-0">
                                <span>KEMBALI KE DASHBOARD SISWA</span>
                                <span>→</span>
                            </a>
                        @else
                            <button type="submit"
                                class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-[#f6d365] to-[#e2af3b] hover:from-[#fae082] hover:to-[#ebb946] text-slate-950 font-bold text-xs tracking-wider uppercase shadow-[0_8px_25px_rgba(242,201,92,0.28)] transition inline-flex items-center justify-center gap-2 cursor-pointer shrink-0">
                                <span>SIMPAN &amp; KIRIM REFLEKSI</span>
                                <span class="w-4 h-4 rounded-full bg-slate-950 text-[#f2c95c] flex items-center justify-center text-[10px]">✓</span>
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- SCRIPT PENGHITUNG KARAKTER & JUMLAH KOLOM TERISI -->
    <script>
        const inputs = document.querySelectorAll('.reflection-input');
        const filledCounter = document.getElementById('filledCounter');

        function updateReflectionStats() {
            let filledCount = 0;

            inputs.forEach(input => {
                const len = input.value.trim().length;
                if (len > 0) {
                    filledCount++;
                }

                const counterEl = document.querySelector(`.char-counter[data-target="${input.id}"]`);
                if (counterEl) {
                    counterEl.textContent = `${input.value.length} / 300 karakter`;
                }
            });

            if (filledCounter) {
                filledCounter.textContent = `${filledCount} / 4 Terisi`;
            }
        }

        inputs.forEach(input => {
            input.addEventListener('input', updateReflectionStats);
        });

        updateReflectionStats();
    </script>
</body>
</html>
