<x-app-layout>
    @section('header', 'Booking Layanan')

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Filter & Action -->
            <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
                <form method="GET" action="{{ route('bookings.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1 w-full md:w-auto">
                    <div class="relative group max-w-sm w-full">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:border-emerald-500 transition-all shadow-sm"
                            placeholder="Cari nama atau no hp...">
                    </div>

                    <select name="status" class="py-2.5 px-4 bg-white border border-slate-200 rounded-xl text-sm focus:border-emerald-500 transition-all shadow-sm text-slate-600">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Batal</option>
                    </select>
                    
                    <button type="submit" class="px-5 py-2.5 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-900 transition-colors shadow-sm">
                        Filter
                    </button>
                    
                    @if(request()->has('search') || request()->has('status'))
                        <a href="{{ route('bookings.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-200 transition-colors">
                            Reset
                        </a>
                    @endif
                </form>

                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-booking-modal')" 
                    class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all shadow-sm flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Booking
                </button>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                                <th class="px-6 py-4">Waktu Booking</th>
                                <th class="px-6 py-4">Pelanggan</th>
                                <th class="px-6 py-4">Layanan</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($bookings as $booking)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ $booking->booking_time->format('d M Y') }}</div>
                                    <div class="text-sm text-emerald-600 font-semibold">{{ $booking->booking_time->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700">{{ $booking->customer_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->customer_phone ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-slate-600">{{ $booking->service->name ?? 'Lainnya' }}</div>
                                    @if($booking->notes)
                                        <div class="text-xs text-slate-400 mt-1 italic">"{{ Str::limit($booking->notes, 30) }}"</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($booking->status == 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">Menunggu</span>
                                    @elseif($booking->status == 'completed')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Selesai</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Batal</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($booking->status == 'pending')
                                            <!-- Tombol Selesai -->
                                            <form action="{{ route('bookings.status', $booking->id) }}" method="POST" onsubmit="return confirm('Tandai booking ini sebagai selesai?')" class="inline-block">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="p-2 text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors" title="Selesai">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                </button>
                                            </form>
                                            
                                            <!-- Tombol Batal -->
                                            <form action="{{ route('bookings.status', $booking->id) }}" method="POST" onsubmit="return confirm('Tandai booking ini sebagai batal?')" class="inline-block">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors" title="Batal">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <!-- Hapus Permanen -->
                                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Hapus data booking ini secara permanen?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-400 hover:text-red-600 bg-white border border-slate-200 hover:border-red-200 rounded-lg transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    Tidak ada data jadwal booking yang ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Input Booking -->
    <x-modal name="add-booking-modal" focusable>
        <div class="p-6 bg-white rounded-3xl">
            <h2 class="text-xl font-bold text-slate-800 mb-6 pb-4 border-b border-slate-100">Tambah Jadwal Booking</h2>

            <form method="post" action="{{ route('bookings.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Pelanggan <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_name" required class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="Contoh: Budi Santoso">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nomor HP / WhatsApp</label>
                        <input type="text" name="customer_phone" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium" placeholder="Contoh: 08123456789">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Booking <span class="text-red-500">*</span></label>
                            <input type="text" name="booking_date" required class="datepicker w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium bg-white" placeholder="Pilih Tanggal...">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Jam Booking <span class="text-red-500">*</span></label>
                            <input type="text" name="booking_time" required class="timepicker w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium bg-white" placeholder="Pilih Jam...">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Layanan yang Diinginkan</label>
                        <select name="service_id" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium">
                            <option value="">-- Bebas / Belum Menentukan --</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Catatan (Opsional)</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 font-medium text-sm" placeholder="Contoh: Ingin ditangani oleh Kapster A..."></textarea>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 font-bold text-sm hover:bg-slate-50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700 shadow-sm transition-colors">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
