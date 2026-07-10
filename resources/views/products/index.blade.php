<x-app-layout>
    @section('header')
    <div class="relative z-10">
        <div class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative flex flex-col md:flex-row md:items-end justify-between gap-4">

            <div>
                <div class="flex items-center text-xs font-semibold text-emerald-600/70 mb-1 uppercase tracking-wider">
                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Master Data <span class="mx-2 text-emerald-300">/</span> Produk
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Data <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Produk</span>
                </h2>
            </div>
        </div>
    </div>
    @endsection

    <div class="pt-2 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">



            <div class="mb-6 flex flex-col md:flex-row gap-4 mt-2">
                <form method="GET" action="{{ route('products.index') }}" class="flex-1 flex flex-col md:flex-row gap-3 w-full">

                    <div class="relative flex-1 group">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors pointer-events-none">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-12 pr-4 py-3 border-slate-200 rounded-xl bg-white text-slate-700 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm transition-all"
                            placeholder="Cari nama produk..." onchange="this.form.submit()">
                    </div>
                </form>

                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-product-modal')"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-emerald-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-emerald-700 active:bg-emerald-800 transition-all shadow-sm hover:shadow transform hover:-translate-y-0.5 w-full sm:w-auto">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Produk
                </button>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                                <th class="px-6 py-4">Nama Item</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4 text-center">Stok</th>
                                <th class="px-6 py-4">Update Terakhir</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($products as $product)
                            <tr class="hover:bg-slate-50 transition-colors group">

                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-lg flex items-center justify-center mr-3 border border-slate-100 bg-amber-50 text-amber-500">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-700">{{ $product->name }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <span class="text-sm font-bold {{ $product->stock <= 5 ? 'text-red-500' : 'text-emerald-600' }}">
                                            {{ $product->stock }}
                                        </span>
                                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'stock-modal-{{ $product->id }}')"
                                            class="p-1 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all" title="Atur Stok">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    @if($product->latestLog && $product->latestLog->user)
                                    <div class="flex items-center gap-2">
                                        <div class="h-6 w-6 rounded-full bg-emerald-100 flex items-center justify-center text-[10px] font-bold text-emerald-700">
                                            {{ substr($product->latestLog->user->name, 0, 1) }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-xs font-medium text-slate-700">{{ $product->latestLog->user->name }}</span>
                                            <span class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($product->latestLog->created_at)->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-xs text-slate-400 italic">Belum ada log</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">

                                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'edit-product-modal-{{ $product->id }}')"
                                            class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all" title="Edit Data">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus item ini selamanya?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>

                                    <x-modal name="edit-product-modal-{{ $product->id }}" focusable>
                                        <div class="p-6 bg-white">
                                            <h2 class="text-lg font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Edit Produk</h2>

                                            <form method="post" action="{{ route('products.update', $product->id) }}">
                                                @csrf @method('PUT')

                                                <div class="space-y-4">
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Item</label>
                                                        <input type="text" name="name" value="{{ $product->name }}" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 font-medium text-slate-700">
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga (Rp)</label>
                                                        <input type="number" name="price" value="{{ round($product->price) }}" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 font-medium text-slate-700">
                                                    </div>
                                                </div>

                                                <div class="mt-8 flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                                                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium text-sm hover:bg-blue-700 shadow-sm">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </x-modal>

                                    <x-modal name="stock-modal-{{ $product->id }}" focusable>
                                        <div class="p-6 bg-white">
                                            <div class="flex justify-between items-start mb-6 border-b border-slate-100 pb-4">
                                                <div>
                                                    <h2 class="text-lg font-bold text-slate-800">Update Stok</h2>
                                                    <p class="text-sm text-slate-500">{{ $product->name }}</p>
                                                </div>
                                                <div class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">
                                                    Stok Saat Ini: {{ $product->stock }}
                                                </div>
                                            </div>

                                            <form method="post" action="{{ route('products.stock', $product->id) }}">
                                                @csrf @method('PUT')

                                                <div class="grid grid-cols-2 gap-4 mb-6">
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="type" value="in" class="peer sr-only" checked>
                                                        <div class="p-4 rounded-xl border border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition-all text-center hover:bg-slate-50">
                                                            <svg class="w-6 h-6 mx-auto mb-2 text-slate-400 peer-checked:text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                            </svg>
                                                            <div class="font-semibold text-sm">Barang Masuk</div>
                                                        </div>
                                                    </label>
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="type" value="out" class="peer sr-only">
                                                        <div class="p-4 rounded-xl border border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 transition-all text-center hover:bg-slate-50">
                                                            <svg class="w-6 h-6 mx-auto mb-2 text-slate-400 peer-checked:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                            </svg>
                                                            <div class="font-semibold text-sm">Barang Keluar</div>
                                                        </div>
                                                    </label>
                                                </div>

                                                <div class="mb-6">
                                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jumlah Qty</label>
                                                    <input type="number" name="qty" min="1" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="0">
                                                </div>

                                                <div class="flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium text-sm hover:bg-emerald-700 shadow-sm">Update Stok</button>
                                                </div>
                                            </form>
                                        </div>
                                    </x-modal>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    Tidak ada data yang ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="add-product-modal" focusable>
        <div class="p-6 bg-white">
            <h2 class="text-lg font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Tambah Item Baru</h2>

            <form method="post" action="{{ route('products.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Produk</label>
                        <input type="text" name="name" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="Contoh: Pomade Strong Hold">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga (Rp)</label>
                            <input type="number" name="price" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="0">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Stok Awal</label>
                            <input type="number" name="stock" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="0">
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium text-sm hover:bg-emerald-700 shadow-sm">Simpan Data</button>
                </div>
            </form>

        </div>
    </x-modal>
</x-app-layout>