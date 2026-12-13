@php
    $activeGuruMenu = $activeGuruMenu ?? 'dashboard';
@endphp

<!-- SIDEBAR NAVIGASI PORTAL GURU -->
<aside class="w-full md:w-56 bg-[#0d1320] border-b md:border-b-0 md:border-r border-slate-800/80 flex md:flex-col justify-between px-4 py-3 md:py-6 shrink-0 z-30">
    <div class="flex md:flex-col items-center md:items-stretch justify-between w-full gap-3 md:gap-7">
        <!-- Brand Header Portal Guru -->
        <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 px-1">
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-amber-400 shadow-inner shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
                </svg>
            </div>
            <div class="leading-tight">
                <p class="font-theater text-xs font-bold tracking-wider text-white uppercase">THEATER</p>
                <p class="font-theater text-xs font-bold tracking-wider text-white uppercase">DIRECTOR</p>
                <p class="text-[10px] font-semibold tracking-widest text-[#f2c95c] uppercase mt-0.5">PORTAL GURU</p>
            </div>
        </a>

        <!-- 5 Menu Navigasi Portal Guru -->
        <nav class="flex md:flex-col items-center md:items-stretch gap-1.5 md:gap-2 overflow-x-auto md:overflow-visible">
            <!-- 1. Dashboard -->
            <a href="{{ route('guru.dashboard') }}"
               class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs whitespace-nowrap transition
               {{ $activeGuruMenu === 'dashboard' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 font-medium' }}">
                @if ($activeGuruMenu === 'dashboard')
                    <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- 2. Data Siswa -->
            <a href="{{ route('guru.siswa.index') }}"
               class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs whitespace-nowrap transition
               {{ $activeGuruMenu === 'siswa' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 font-medium' }}">
                @if ($activeGuruMenu === 'siswa')
                    <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                </svg>
                <span>Data Siswa</span>
            </a>

            <!-- 3. Kelola Soal -->
            <a href="{{ route('guru.soal.index') }}"
               class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs whitespace-nowrap transition
               {{ $activeGuruMenu === 'soal' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 font-medium' }}">
                @if ($activeGuruMenu === 'soal')
                    <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487 18.55 2.8a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l10.632-10.631ZM19.5 7.125 16.875 4.5"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25V19.5A2.25 2.25 0 0 1 17.25 21.75H6.75A2.25 2.25 0 0 1 4.5 19.5V8.75A2.25 2.25 0 0 1 6.75 6.5h5.25"/>
                </svg>
                <span>Kelola Soal</span>
            </a>

            <!-- 4. Hasil Permainan -->
            <a href="{{ route('guru.hasil.index') }}"
               class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs whitespace-nowrap transition
               {{ $activeGuruMenu === 'hasil' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 font-medium' }}">
                @if ($activeGuruMenu === 'hasil')
                    <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M18.75 4.236c.982.143 1.954.317 2.916.52A6.003 6.003 0 0 1 16.27 9.728M18.75 4.236V4.5c0 2.108-.966 3.99-2.48 5.228m0 0a6.023 6.023 0 0 1-2.77.704 6.023 6.023 0 0 1-2.77-.704"/>
                </svg>
                <span>Hasil Permainan</span>
            </a>

            <!-- 5. Jawaban Refleksi -->
            <a href="{{ route('guru.refleksi.index') }}"
               class="relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs whitespace-nowrap transition
               {{ $activeGuruMenu === 'refleksi' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 font-medium' }}">
                @if ($activeGuruMenu === 'refleksi')
                    <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                </svg>
                <span>Jawaban Refleksi</span>
            </a>
        </nav>
    </div>

    <!-- Tombol Logout Guru di Bagian Bawah Sidebar -->
    <form action="{{ route('guru.logout') }}" method="POST" class="md:mt-6">
        @csrf
        <button type="submit"
            title="Keluar dari Portal Guru"
            class="flex items-center justify-center md:justify-start gap-2.5 w-full px-3.5 py-2.5 rounded-xl text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/30 text-xs font-medium transition cursor-pointer">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
            </svg>
            <span>Logout</span>
        </button>
    </form>
</aside>
