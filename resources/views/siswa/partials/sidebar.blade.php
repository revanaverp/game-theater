@php
    $activeMenu = $activeMenu ?? 'dashboard';
@endphp

<!-- SIDEBAR NAVIGASI KIRI SERAGAM -->
<aside class="w-full md:w-24 bg-[#0d1320] border-b md:border-b-0 md:border-r border-slate-800/80 flex md:flex-col items-center justify-between px-4 py-3 md:py-6 shrink-0 z-30">
    <!-- Logo Topeng Teater -->
    <a href="{{ route('siswa.dashboard') }}"
       class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-400/40 flex items-center justify-center text-amber-400 shadow-inner hover:bg-amber-500/20 transition"
       title="Dashboard Theater Director">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5C4 4.67 4.67 4 5.5 4h13c.83 0 1.5.67 1.5 1.5v6.25c0 4.55-3.58 8.25-8 8.25s-8-3.7-8-8.25V5.5Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10h.01M15.5 10h.01M9 14.25c.85 1 1.9 1.5 3 1.5s2.15-.5 3-1.5"/>
        </svg>
    </a>

    <!-- Menu Navigasi Tengah (3 Menu Utama Sesuai Referensi) -->
    <nav class="flex md:flex-col items-center gap-2 md:gap-6 md:my-auto">
        <!-- 1. Dashboard -->
        <a href="{{ route('siswa.dashboard') }}"
           class="relative flex flex-col items-center justify-center px-3 py-2 rounded-xl text-[11px] text-center transition
           {{ $activeMenu === 'dashboard' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
            @if ($activeMenu === 'dashboard')
                <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
            @endif
            <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- 2. Misi 1–4 -->
        <a href="{{ route('siswa.misi1') }}"
           class="relative flex flex-col items-center justify-center px-2.5 py-2 rounded-xl text-[11px] text-center leading-tight transition
           {{ $activeMenu === 'misi' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
            @if ($activeMenu === 'misi')
                <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
            @endif
            @if ($activeMenu === 'misi')
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm14.024-.983a1.125 1.125 0 0 1 0 1.966l-5.603 3.113A1.125 1.125 0 0 1 9 15.113V8.887c0-.857.921-1.4 1.671-.983l5.603 3.113Z" clip-rule="evenodd"/>
                </svg>
            @else
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 0 1 0 .656l-5.603 3.113a.375.375 0 0 1-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112Z"/>
                </svg>
            @endif
            <span>Misi 1&ndash;4</span>
        </a>

        <!-- 3. Hasil & Refleksi -->
        <a href="{{ route('siswa.hasil') }}"
           class="relative flex flex-col items-center justify-center px-2.5 py-2 rounded-xl text-[11px] text-center leading-tight transition
           {{ $activeMenu === 'hasil' ? 'bg-amber-400/10 text-[#f2c95c] font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
            @if ($activeMenu === 'hasil')
                <span class="hidden md:block absolute -left-4 top-2 bottom-2 w-1 rounded-r bg-[#f2c95c]"></span>
            @endif
            @if ($activeMenu === 'hasil')
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M5.478 5.559A1.5 1.5 0 0 1 6.912 4.5H9A.75.75 0 0 0 9 3H6.912a3 3 0 0 0-2.868 2.118l-2.411 7.838a3 3 0 0 0-.133.882V18a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-4.162c0-.299-.045-.596-.133-.882l-2.412-7.838A3 3 0 0 0 17.088 3H15a.75.75 0 0 0 0 1.5h2.088a1.5 1.5 0 0 1 1.434 1.059l2.213 7.191H17.89a3 3 0 0 0-2.684 1.658l-.256.513a1.5 1.5 0 0 1-1.342.829h-3.218a1.5 1.5 0 0 1-1.342-.83l-.256-.512a3 3 0 0 0-2.684-1.658H3.265l2.213-7.191Z" clip-rule="evenodd"/>
                </svg>
            @else
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
            @endif
            <span>Hasil &amp;<br class="hidden md:inline"> Refleksi</span>
        </a>
    </nav>

    <!-- Tombol Logout di Bagian Bawah Sidebar -->
    <form action="{{ route('siswa.logout') }}" method="POST">
        @csrf
        <button type="submit"
            title="Keluar dari akun"
            class="flex flex-col items-center justify-center px-3 py-2 rounded-xl text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/30 text-[11px] font-medium transition cursor-pointer">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
            </svg>
            <span>Logout</span>
        </button>
    </form>
</aside>