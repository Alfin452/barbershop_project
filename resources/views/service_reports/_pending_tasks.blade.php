@if(isset($pending_bookings) && $pending_bookings->count() > 0)
    <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center gap-2">
        <span class="w-3 h-3 bg-red-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(239,68,68,0.7)]"></span>
        Tugas Saya Hari Ini (Belum Dikonfirmasi)
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($pending_bookings as $pb)
            @php
                $bookingDate = \Carbon\Carbon::parse($pb->booking_time)->startOfDay();
                $today = now()->timezone('Asia/Makassar')->startOfDay();
                $isFuture = $bookingDate->greaterThan($today);
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 relative overflow-hidden group hover:border-emerald-500/50 transition-colors">
                <div class="absolute top-0 left-0 w-1 h-full {{ $isFuture ? 'bg-slate-300' : 'bg-emerald-500' }}"></div>
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="text-xs font-bold {{ $isFuture ? 'text-slate-500' : 'text-emerald-600' }}">
                            {{ \Carbon\Carbon::parse($pb->booking_time)->translatedFormat('d M Y, H:i') }} WITA
                        </p>
                        <h4 class="text-lg font-black text-slate-800 mt-1">{{ $pb->customer_name }}</h4>
                    </div>
                </div>
                <div class="mb-4 space-y-3">
                    @if(is_array($pb->services) && count($pb->services) > 0)
                        <div>
                            <p class="text-sm font-bold text-slate-700 mb-1">Layanan:</p>
                            <ul class="list-disc pl-4 text-sm text-slate-600 marker:text-emerald-500">
                                @foreach($pb->services as $serviceId)
                                    @php $serviceName = \App\Models\Service::find($serviceId)->name ?? 'Layanan Dihapus'; @endphp
                                    <li>{{ $serviceName }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div>
                            <p class="text-sm text-slate-500 italic">Tidak ada layanan</p>
                        </div>
                    @endif

                    @if(is_array($pb->products) && count($pb->products) > 0)
                        <div>
                            <p class="text-sm font-bold text-slate-700 mb-1">Produk:</p>
                            <ul class="list-disc pl-4 text-sm text-slate-600 marker:text-emerald-500">
                                @foreach($pb->products as $productId)
                                    @php $productName = \App\Models\Product::find($productId)->name ?? 'Produk Dihapus'; @endphp
                                    <li>{{ $productName }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                @if($isFuture)
                    <button type="button" class="w-full bg-slate-100 text-slate-400 border border-slate-200 text-sm font-bold py-2.5 rounded-xl cursor-not-allowed shadow-sm" disabled>
                        Belum Waktunya
                    </button>
                @else
                    <form action="{{ route('service-reports.storeFromBooking') }}" method="POST" onsubmit="return confirm('Selesaikan tugas ini dan ajukan ke Admin?')">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $pb->id }}">
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold py-2.5 rounded-xl transition-colors shadow-sm">
                            Selesaikan Tugas
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
    
    <h3 class="text-lg font-black text-slate-800 mt-8 mb-4">Riwayat Kinerja</h3>
@else
    <h3 class="text-lg font-black text-slate-800 mb-4">Riwayat Kinerja</h3>
@endif
