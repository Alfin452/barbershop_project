<x-app-layout>
    @section('header')
    <div class="relative z-10">
        <div class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="flex items-center text-xs font-semibold text-emerald-600/70 mb-1 uppercase tracking-wider">
                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Overview
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Dashboard <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Utama</span>
                </h2>
            </div>

            <div class="flex items-center bg-white border border-emerald-100 shadow-sm rounded-2xl px-5 py-3">
                <div class="text-right">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Hari Ini</p>
                    <p class="text-sm font-bold text-slate-700 leading-none">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-50 rounded-bl-[50%] -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Omzet Hari Ini</p>
                        <h3 class="text-2xl font-black text-emerald-600">Rp {{ number_format($todayIncome, 0, ',', '.') }}</h3>
                        <p class="text-[10px] text-slate-400 mt-1">{{ $todayTransactionCount }} Transaksi berhasil</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-bl-[50%] -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kehadiran Karyawan</p>
                        <h3 class="text-2xl font-black text-blue-600">{{ $presentEmployees }} <span class="text-sm text-slate-400 font-medium">/ {{ $totalEmployees }}</span></h3>
                        <p class="text-[10px] text-slate-400 mt-1">Orang sudah absen masuk</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-orange-50 rounded-bl-[50%] -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Stok Kritis</p>
                        <h3 class="text-2xl font-black text-orange-500">{{ $lowStocks->count() }} <span class="text-sm text-slate-400 font-medium">Item</span></h3>
                        <p class="text-[10px] text-slate-400 mt-1">Perlu segera restock</p>
                    </div>
                </div>

                @if(Auth::user()->role !== 'owner')
                <div class="bg-slate-900 p-6 rounded-3xl shadow-lg shadow-slate-200 relative overflow-hidden text-white flex flex-col justify-center items-start">
                    <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                    <h3 class="font-bold text-lg mb-1 relative z-10">Menu Cepat</h3>
                    <div class="flex gap-2 mt-2 relative z-10">
                        <a href="{{ route('transactions.index') }}" class="p-2 bg-emerald-500 rounded-lg hover:bg-emerald-400 transition shadow-lg" title="Kasir">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </a>
                        <a href="{{ route('attendance.index') }}" class="p-2 bg-blue-500 rounded-lg hover:bg-blue-400 transition shadow-lg" title="Absen">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </a>
                        <a href="{{ route('products.index') }}" class="p-2 bg-orange-500 rounded-lg hover:bg-orange-400 transition shadow-lg" title="Stok">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Transaksi Terakhir</h3>
                        @if(Auth::user()->role !== 'owner')
                        <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Lihat Semua →</a>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <tbody class="divide-y divide-slate-50">
                                @forelse($recentTransactions as $trx)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-700">{{ $trx->invoice_code }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $trx->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500">
                                                {{ substr($trx->user->name, 0, 1) }}
                                            </div>
                                            <span class="text-xs text-slate-600">{{ $trx->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">
                                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-slate-400 text-xs">Belum ada transaksi hari ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-1 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-orange-50">
                        <h3 class="font-bold text-orange-800">Stok Menipis!</h3>
                        <span class="bg-white text-orange-600 px-2 py-1 rounded text-xs font-bold">{{ $lowStocks->count() }}</span>
                    </div>
                    <div class="p-4">
                        @forelse($lowStocks as $item)
                        <div class="flex justify-between items-center mb-3 pb-3 border-b border-slate-50 last:border-0 last:mb-0 last:pb-0">
                            <div>
                                <div class="font-bold text-slate-700 text-sm">{{ $item->name }}</div>
                                <div class="text-[10px] text-slate-400">ID: {{ $item->id }}</div>
                            </div>
                            <div class="text-right">
                                <span class="block text-lg font-black text-red-500">{{ $item->stock }}</span>
                                <span class="text-[10px] text-red-400">Sisa</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-emerald-200 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-slate-400">Stok aman terkendali.</p>
                        </div>
                        @endforelse

                        @if($lowStocks->count() > 0)
                        <a href="{{ route('products.index') }}" class="block w-full py-2 mt-4 bg-orange-100 text-orange-600 text-center text-xs font-bold rounded-xl hover:bg-orange-200 transition">
                            Restock Sekarang
                        </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>