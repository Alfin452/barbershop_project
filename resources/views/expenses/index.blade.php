<x-app-layout>
    <div class="p-4 sm:p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-black text-emerald-900 leading-tight">
                        Pengeluaran Operasional
                    </h2>
                    <p class="text-emerald-600/80 text-sm mt-1">Catat seluruh pengeluaran barbershop (listrik, air, belanja alat/produk).</p>
                </div>
                <button onclick="document.getElementById('addExpenseModal').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-emerald-200 transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Pengeluaran
                </button>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl relative flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-emerald-800 uppercase bg-emerald-50/50 border-b border-emerald-100">
                            <tr>
                                <th class="px-6 py-4 font-black">Tanggal</th>
                                <th class="px-6 py-4 font-black">Kategori</th>
                                <th class="px-6 py-4 font-black">Keterangan</th>
                                <th class="px-6 py-4 font-black">Nominal</th>
                                <th class="px-6 py-4 font-black">Kasir</th>
                                <th class="px-6 py-4 font-black text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($expenses as $exp)
                                <tr class="hover:bg-emerald-50/30 transition-colors">
                                    <td class="px-6 py-4 font-medium text-emerald-900">{{ \Carbon\Carbon::parse($exp->date)->translatedFormat('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-1 rounded-lg">
                                            {{ $exp->category }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-emerald-700">{{ $exp->description }}</td>
                                    <td class="px-6 py-4 font-bold text-red-600">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-emerald-700">{{ $exp->user->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('expenses.destroy', $exp->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data pengeluaran ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-medium bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-emerald-500 font-medium">Belum ada data pengeluaran yang dicatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Tambah Pengeluaran -->
    <div id="addExpenseModal" class="fixed inset-0 z-50 hidden bg-emerald-900/40 backdrop-blur-sm overflow-y-auto h-full w-full flex items-center justify-center">
        <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-xl border border-emerald-100">
            <div class="flex items-center justify-between p-5 border-b border-emerald-50">
                <h3 class="text-lg font-black text-emerald-900">Catat Pengeluaran</h3>
                <button onclick="document.getElementById('addExpenseModal').classList.add('hidden')" class="text-emerald-400 hover:text-emerald-600 hover:bg-emerald-50 p-1.5 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form action="{{ route('expenses.store') }}" method="POST" class="p-5">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-1.5">Tanggal</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full bg-emerald-50/50 border border-emerald-200 text-emerald-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-1.5">Kategori</label>
                        <select name="category" required class="w-full bg-emerald-50/50 border border-emerald-200 text-emerald-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                            <option value="Operasional (Listrik/Air)">Operasional (Listrik/Air/Wifi)</option>
                            <option value="Belanja (Produk/Alat)">Belanja (Produk/Alat)</option>
                            <option value="Pemeliharaan">Pemeliharaan & Perbaikan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-1.5">Keterangan / Catatan</label>
                        <input type="text" name="description" placeholder="Contoh: Beli token listrik 100rb" required class="w-full bg-emerald-50/50 border border-emerald-200 text-emerald-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-1.5">Total Nominal (Rp)</label>
                        <input type="number" name="amount" min="1000" placeholder="Contoh: 100000" required class="w-full bg-emerald-50/50 border border-emerald-200 text-emerald-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="document.getElementById('addExpenseModal').classList.add('hidden')" class="w-full px-4 py-2.5 text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="w-full px-4 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-lg shadow-emerald-200 transition-colors">Simpan Pengeluaran</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
