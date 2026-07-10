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
                    Master Data <span class="mx-2 text-emerald-300">/</span> Layanan
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Data <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Layanan</span>
                </h2>
            </div>
        </div>
    </div>
    @endsection

    <div class="pt-2 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">



            <div class="mb-6 flex flex-col md:flex-row gap-4 mt-2">
                <form method="GET" action="{{ route('services.index') }}" class="flex-1 flex flex-col md:flex-row gap-3 w-full">
                    
                    <!-- Search Input -->
                    <div class="relative flex-1 group">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors pointer-events-none">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-12 pr-4 py-3 border-slate-200 rounded-xl bg-white text-slate-700 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm transition-all"
                            placeholder="Cari nama atau deskripsi layanan..." onchange="this.form.submit()">
                    </div>

                    <!-- Sort Filter -->
                    <div class="relative min-w-[220px]">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                        </div>
                        <select name="sort" onchange="this.form.submit()"
                            class="appearance-none block w-full pl-12 pr-10 py-3 border-slate-200 rounded-xl bg-white text-slate-700 font-medium focus:border-emerald-500 focus:ring-emerald-500 cursor-pointer shadow-sm">
                            <option value="">Urutkan Terbaru</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </form>

                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-service-modal')"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-emerald-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-emerald-700 active:bg-emerald-800 transition-all shadow-sm hover:shadow transform hover:-translate-y-0.5 w-full sm:w-auto">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Layanan
                </button>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                                <th class="px-6 py-4">Nama Layanan</th>
                                <th class="px-6 py-4">Harga (Rp)</th>
                                <th class="px-6 py-4">Deskripsi</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($services as $service)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700">{{ $service->name }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-emerald-600 whitespace-nowrap">
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-slate-500 text-sm">
                                    {{ $service->description ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button x-data="" @click.prevent="$dispatch('open-modal', 'edit-service-modal-{{ $service->id }}')" class="p-2 text-slate-400 hover:text-emerald-600 bg-white border border-slate-200 hover:border-emerald-200 rounded-lg shadow-sm transition-all">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        </button>

                                        <form action="{{ route('services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>

                                    <x-modal name="edit-service-modal-{{ $service->id }}" focusable>
                                        <div class="p-6 bg-white text-left">
                                            <h2 class="text-lg font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Edit Layanan</h2>

                                            <form method="post" action="{{ route('services.update', $service->id) }}">
                                                @csrf @method('PUT')
                                                <div class="space-y-4">
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Layanan</label>
                                                        <input type="text" name="name" value="{{ $service->name }}" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 font-medium text-slate-700">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga (Rp)</label>
                                                        <input type="number" name="price" value="{{ round($service->price) }}" required class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 font-medium text-slate-700">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Deskripsi</label>
                                                        <textarea name="description" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-slate-700">{{ $service->description }}</textarea>
                                                    </div>
                                                </div>

                                                <div class="mt-8 flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium text-sm hover:bg-slate-50">Batal</button>
                                                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium text-sm hover:bg-blue-700 shadow-sm">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </x-modal>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada data layanan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="add-service-modal" focusable>
        <div class="p-6 bg-white">
            <h2 class="text-lg font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Tambah Layanan Baru</h2>

            <form method="post" action="{{ route('services.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Layanan</label>
                        <input type="text" name="name" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="Contoh: Potong Rambut">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Harga (Rp)</label>
                        <input type="number" name="price" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="0">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Deskripsi</label>
                        <textarea name="description" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" placeholder="Opsional"></textarea>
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
