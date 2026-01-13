<aside class="flex flex-col w-64 h-screen px-5 py-8 overflow-y-auto bg-gradient-to-b from-emerald-900 to-green-900 border-r border-emerald-800 shadow-2xl">
    <a href="#" class="flex items-center mb-10 space-x-3 text-white px-2">
        <div class="p-2 bg-white/10 rounded-xl backdrop-blur-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0 0L3 3" />
            </svg>
        </div>
        <span class="text-xl font-bold tracking-wide text-emerald-50">Hijau Daun</span>
    </a>

    <div class="flex flex-col justify-between flex-1">
        <nav class="space-y-2">

            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('dashboard') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Dashboard</span>
            </a>

            <a href="{{ route('attendance.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('attendance.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('attendance.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Absensi</span>
            </a>

            <a href="{{ route('transactions.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('transactions.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('transactions.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Kasir</span>
            </a>

            <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('products.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('products.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="mx-3 font-medium text-sm">Stok Barang</span>
            </a>

            @if(Auth::user()->role === 'admin')
            <div class="mt-8 mb-2 text-[10px] font-bold text-emerald-500 uppercase px-4 tracking-widest opacity-80">Admin Area</div>

            <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('users.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('users.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Data Karyawan</span>
            </a>

            <a href="{{ route('schedules.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('schedules.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('schedules.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Atur Jadwal</span>
            </a>

            <a href="{{ route('reports.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('reports.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Laporan & Analisa</span>
            </a>

            <a href="{{ route('payrolls.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('payrolls.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('payrolls.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Input Gaji</span>
            </a>
            @endif

            @if(Auth::user()->role === 'employee')
            <div class="mt-8 mb-2 text-[10px] font-bold text-emerald-500 uppercase px-4 tracking-widest opacity-80">Karyawan Area</div>

            <a href="{{ route('payrolls.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('payrolls.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('payrolls.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Slip Gaji</span>
            </a>
            @endif
        </nav>
    </div>

    <div class="mt-auto pt-6 border-t border-emerald-800/50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center w-full px-4 py-3 text-red-300 transition-all duration-200 rounded-xl hover:bg-red-900/30 hover:text-red-200 group">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="mx-3 font-medium text-sm">Keluar Aplikasi</span>
            </button>
        </form>
    </div>
</aside>