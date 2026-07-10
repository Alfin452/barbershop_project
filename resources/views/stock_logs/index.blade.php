<x-app-layout>
    @section('header', 'Barang Masuk & Keluar')

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Filter & Action -->
            <div class="mb-6 flex flex-col md:flex-row gap-4 mt-2 justify-between items-center">
                <form method="GET" action="{{ route('stock-logs.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1 w-full md:w-auto">
                    <div class="relative group max-w-sm w-full">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors pointer-events-none">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all shadow-sm"
                            placeholder="Cari produk atau catatan...">
                    </div>

                    <select name="type" class="py-2.5 px-4 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all shadow-sm text-slate-600">
                        <option value="">Semua Tipe</option>
                        <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                        <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
                    </select>
                    
                    <button type="submit" class="px-5 py-2.5 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-900 transition-colors shadow-sm">
                        Filter
                    </button>
                    
                    @if(request()->has('search') || request()->has('type'))
                        <a href="{{ route('stock-logs.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-200 transition-colors">
                            Reset
                        </a>
                    @endif
                </form>

                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-stock-modal')" 
                    class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all shadow-sm shadow-emerald-500/30 flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Input Stok
                </button>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Tipe</th>
                                <th class="px-6 py-4">Produk</th>
                                <th class="px-6 py-4 text-center">Qty</th>
                                <th class="px-6 py-4 text-center">Sisa Stok</th>
                                <th class="px-6 py-4">Oleh</th>
                                <th class="px-6 py-4">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($logs as $log)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    <div class="font-medium text-slate-700">{{ $log->created_at->format('d M Y') }}</div>
                                    <div class="text-xs">{{ $log->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($log->type == 'in')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-700">
                                            Masuk
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-red-100 text-red-700">
                                            Keluar
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700">{{ $log->product->name ?? 'Produk Dihapus' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center font-bold {{ $log->type == 'in' ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $log->type == 'in' ? '+' : '-' }}{{ $log->qty }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-slate-700">
                                    {{ $log->current_stock }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-slate-600">{{ $log->user->name ?? 'Sistem' }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $log->note ?: '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    Tidak ada riwayat stok yang ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $logs->links() }}
            </div>

        </div>
    </div>

    <!-- Modal Input Stok -->
    <x-modal name="add-stock-modal" focusable>
        <div class="p-6 bg-white rounded-3xl">
            <h2 class="text-xl font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Input Barang Masuk / Keluar</h2>

            <form method="post" action="{{ route('stock-logs.store') }}">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Produk</label>
                        <select name="product_id" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} (Stok Saat ini: {{ $product->stock }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="in" class="peer sr-only" required>
                            <div class="p-4 rounded-xl border border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition-all text-center hover:bg-slate-50">
                                <svg class="w-6 h-6 mx-auto mb-2 text-slate-400 peer-checked:text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <div class="font-semibold text-sm">Barang Masuk</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="out" class="peer sr-only" required>
                            <div class="p-4 rounded-xl border border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 transition-all text-center hover:bg-slate-50">
                                <svg class="w-6 h-6 mx-auto mb-2 text-slate-400 peer-checked:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <div class="font-semibold text-sm">Barang Keluar</div>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah (Qty)</label>
                        <input type="number" name="qty" min="1" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="Contoh: 10">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Catatan (Opsional)</label>
                        <input type="text" name="note" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="Contoh: Restock dari supplier">
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 font-bold text-sm hover:bg-slate-50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 shadow-sm transition-colors">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
