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

            @if(Auth::user()->role !== 'owner')
            <div x-data="{ open: {{ request()->routeIs('categories.*') || request()->routeIs('services.*') || request()->routeIs('products.*') || request()->routeIs('equipments.*') || request()->routeIs('users.*') ? 'true' : 'false' }} }" class="space-y-1">
                <button @click="open = !open" type="button" class="flex items-center justify-between w-full px-4 py-3 transition-all duration-200 rounded-xl group text-emerald-300 hover:bg-emerald-800/50 hover:text-white">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-emerald-500 group-hover:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                        </svg>
                        <span class="mx-3 font-medium text-sm">Master Data</span>
                    </div>
                    <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="pl-12 pr-4 py-1 space-y-1" 
                     style="display: {{ request()->routeIs('categories.*') || request()->routeIs('services.*') || request()->routeIs('products.*') || request()->routeIs('equipments.*') || request()->routeIs('users.*') || request()->routeIs('customers.*') ? 'block' : 'none' }};">
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('users.index') }}" class="block py-2 text-sm {{ request()->routeIs('users.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Data Karyawan</a>
                    @endif
                    <a href="{{ route('equipments.index') }}" class="block py-2 text-sm {{ request()->routeIs('equipments.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Data Alat</a>
                    <a href="{{ route('services.index') }}" class="block py-2 text-sm {{ request()->routeIs('services.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Data Layanan</a>
                    <a href="{{ route('products.index') }}" class="block py-2 text-sm {{ request()->routeIs('products.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Data Produk</a>
                    <a href="{{ route('categories.index') }}" class="block py-2 text-sm {{ request()->routeIs('categories.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Data Kategori</a>
                    <a href="{{ route('customers.index') }}" class="block py-2 text-sm {{ request()->routeIs('customers.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Data Pelanggan</a>
                </div>
            </div>


            <div x-data="{ open: {{ request()->routeIs('transactions.*') || request()->routeIs('stock-logs.*') || request()->routeIs('expenses.*') ? 'true' : 'false' }} }" class="space-y-1 mt-2">
                <button @click="open = !open" type="button" class="flex items-center justify-between w-full px-4 py-3 transition-all duration-200 rounded-xl group text-emerald-300 hover:bg-emerald-800/50 hover:text-white">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-emerald-500 group-hover:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span class="mx-3 font-medium text-sm">Transaksi</span>
                    </div>
                    <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="pl-12 pr-4 py-1 space-y-1" 
                     style="display: {{ request()->routeIs('transactions.*') || request()->routeIs('stock-logs.*') || request()->routeIs('expenses.*') ? 'block' : 'none' }};">
                    <a href="{{ route('transactions.index') }}" class="block py-2 text-sm {{ request()->routeIs('transactions.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Penjualan (Kasir)</a>
                    <a href="{{ route('stock-logs.index') }}" class="block py-2 text-sm {{ request()->routeIs('stock-logs.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Barang Masuk & Keluar</a>
                    <a href="{{ route('expenses.index') }}" class="block py-2 text-sm {{ request()->routeIs('expenses.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">Pengeluaran Operasional</a>
                </div>
            </div>

            <!-- Old Stok Barang menu moved to Master Data -> Data Produk
            <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('products.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('products.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="mx-3 font-medium text-sm">Stok Barang</span>
            </a>
            -->

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('bookings.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('bookings.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('bookings.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Booking Layanan</span>
            </a>
            @endif

            @if(Auth::user()->role !== 'admin')
            <!-- Jadwal Karyawan -->
            <a href="{{ route('schedules.my') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('schedules.my') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('schedules.my') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Jadwal Saya</span>
            </a>
            @endif

            <!-- Input Kinerja / Verifikasi -->
            <a href="{{ route('service-reports.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('service-reports.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('service-reports.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span class="mx-3 font-medium text-sm">{{ Auth::user()->role === 'admin' ? 'Verifikasi Kinerja' : 'Input Pekerjaan' }}</span>
            </a>
            @endif

            @if(Auth::user()->role === 'admin')
            <div class="mt-8 mb-2 text-[10px] font-bold text-emerald-500 uppercase px-4 tracking-widest opacity-80">Admin Area</div>

            <a href="{{ route('schedules.index') }}" class="flex items-center px-4 py-3 transition-all duration-200 rounded-xl group {{ request()->routeIs('schedules.*') ? 'bg-emerald-500/20 text-white shadow-inner border border-emerald-500/30' : 'text-emerald-300 hover:bg-emerald-800/50 hover:text-white' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('schedules.*') ? 'text-emerald-300' : 'text-emerald-500 group-hover:text-emerald-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="mx-3 font-medium text-sm">Atur Jadwal</span>
            </a>
            @endif

            @if(in_array(Auth::user()->role, ['admin', 'owner']))
            <div x-data="{ open: {{ request()->routeIs('reports.*') ? 'true' : 'false' }} }" class="space-y-1 mt-2">
                <button @click="open = !open" type="button" class="flex items-center justify-between w-full px-4 py-3 transition-all duration-200 rounded-xl group text-emerald-300 hover:bg-emerald-800/50 hover:text-white">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-emerald-500 group-hover:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="mx-3 font-medium text-sm text-left">Laporan Pendapatan</span>
                    </div>
                    <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="pl-12 pr-4 py-1 space-y-1" 
                     style="display: {{ request()->routeIs('reports.*') ? 'block' : 'none' }};">
                    <a href="{{ route('reports.index', ['tab' => 'omzet']) }}" class="block py-2 text-sm {{ request('tab', 'omzet') === 'omzet' && request()->routeIs('reports.*') ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">1. Keuangan</a>
                    <a href="{{ route('reports.index', ['tab' => 'kinerja']) }}" class="block py-2 text-sm {{ request('tab') === 'kinerja' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">2. Kinerja</a>
                    <a href="{{ route('reports.index', ['tab' => 'stok']) }}" class="block py-2 text-sm {{ request('tab') === 'stok' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">3. Stok Barang</a>
                    <a href="{{ route('reports.index', ['tab' => 'top_services']) }}" class="block py-2 text-sm {{ request('tab') === 'top_services' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">4. Layanan Terlaris</a>
                    <a href="{{ route('reports.index', ['tab' => 'top_customers']) }}" class="block py-2 text-sm {{ request('tab') === 'top_customers' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">5. Pelanggan Loyal</a>
                    <a href="{{ route('reports.index', ['tab' => 'busiest_days']) }}" class="block py-2 text-sm {{ request('tab') === 'busiest_days' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">6. Tren Hari Sibuk</a>
                    <a href="{{ route('reports.index', ['tab' => 'stock_movement']) }}" class="block py-2 text-sm {{ request('tab') === 'stock_movement' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">7. Mutasi Stok</a>
                    <a href="{{ route('reports.index', ['tab' => 'equipment_assets']) }}" class="block py-2 text-sm {{ request('tab') === 'equipment_assets' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">8. Kondisi Peralatan</a>
                    <a href="{{ route('reports.index', ['tab' => 'profit_loss']) }}" class="block py-2 text-sm {{ request('tab') === 'profit_loss' ? 'text-white font-bold' : 'text-emerald-400 hover:text-white' }} transition-colors">9. Laba Rugi</a>
                </div>
            </div>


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