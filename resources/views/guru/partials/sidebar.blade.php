@php
    $currentMenu = $activeMenu ?? $activeGuruMenu ?? 'dashboard';
@endphp

<aside class="w-full md:w-64 shrink-0 bg-[#0b101b] border-b md:border-b-0 md:border-r border-slate-800/80 flex flex-col justify-between p-4 md:p-5">
    <div>
        <!-- Brand Header -->
        <div class="flex items-center gap-3 pb-5 mb-5 border-b border-slate-800/80">
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-[#f2c95c] shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 9.5h.01M15.5 9.5h.01M9 13.75c.85.85 1.85 1.25 3 1.25s2.15-.4 3-1.25"/>
                </svg>
            </div>
            <div class="min-w-0">
                <div class="font-theater text-sm font-bold tracking-wider text-white leading-tight uppercase">
                    DI BALIK TIRAI
                </div>
                <div class="text-[10px] font-bold tracking-widest uppercase text-[#f2c95c] mt-0.5">
                    PORTAL GURU
                </div>
            </div>
        </div>

        <!-- Menu Navigasi Guru -->
        <nav class="flex md:flex-col gap-1.5 overflow-x-auto pb-1 md:pb-0 text-xs font-semibold">
            <a href="{{ route('guru.dashboard') }}"
               class="relative flex items-center gap-3 px-4 py-3 rounded-xl whitespace-nowrap transition {{ $currentMenu === 'dashboard' ? 'bg-amber-400/10 text-[#f2c95c] font-bold' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
                @if ($currentMenu === 'dashboard')
                    <span class="hidden md:block absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('guru.siswa.index') }}"
               class="relative flex items-center gap-3 px-4 py-3 rounded-xl whitespace-nowrap transition {{ $currentMenu === 'siswa' ? 'bg-amber-400/10 text-[#f2c95c] font-bold' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
                @if ($currentMenu === 'siswa')
                    <span class="hidden md:block absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                </svg>
                <span>Data Siswa</span>
            </a>

            <a href="{{ route('guru.hasil.index') }}"
               class="relative flex items-center gap-3 px-4 py-3 rounded-xl whitespace-nowrap transition {{ $currentMenu === 'hasil' ? 'bg-amber-400/10 text-[#f2c95c] font-bold' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
                @if ($currentMenu === 'hasil')
                    <span class="hidden md:block absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0"/>
                </svg>
                <span>Hasil Permainan</span>
            </a>

            <a href="{{ route('guru.refleksi.index') }}"
               class="relative flex items-center gap-3 px-4 py-3 rounded-xl whitespace-nowrap transition {{ $currentMenu === 'refleksi' ? 'bg-amber-400/10 text-[#f2c95c] font-bold' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
                @if ($currentMenu === 'refleksi')
                    <span class="hidden md:block absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#f2c95c]"></span>
                @endif
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                </svg>
                <span>Jawaban Refleksi</span>
            </a>
        </nav>
    </div>

    <!-- Tombol Logout -->
    <div class="pt-4 mt-4 border-t border-slate-800/80">
        <form action="{{ route('guru.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-rose-300 text-xs font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>