<x-app-layout>
    @section('header')
    <div class="relative z-10 text-center">
        <div class="absolute -left-10 -top-10 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-400/10 rounded-full blur-3xl pointer-events-none"></div>

        <h2 class="font-black text-3xl tracking-tight text-slate-800 relative inline-block">
            Laporan <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">
                @php
                    $titles = [
                        'omzet' => 'Keuangan',
                        'kinerja' => 'Kinerja',
                        'stok' => 'Stok Barang',
                        'top_services' => 'Layanan Terlaris',
                        'top_customers' => 'Pelanggan Loyal',
                        'busiest_days' => 'Tren Hari Sibuk',
                        'stock_movement' => 'Mutasi Stok',
                        'equipment_assets' => 'Aset Peralatan',
                        'profit_loss' => 'Laba Rugi'
                    ];
                @endphp
                {{ $titles[$tab] ?? 'Analitik' }}
            </span>
            <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-12 h-1 bg-emerald-500 rounded-full"></div>
        </h2>
        <p class="text-slate-500 text-sm mt-3">Pilih kategori laporan untuk melihat data dan mencetak PDF</p>
    </div>
    @endsection

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden min-h-[400px]">

                @if($tab === 'omzet')
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Laporan Omzet</h3>
                            <p class="text-xs text-slate-500">
                                @if($isDaily)
                                    Harian ({{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }})
                                @else
                                    Bulanan ({{ \Carbon\Carbon::parse($startDate)->translatedFormat('M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('M Y') }})
                                @endif
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="omzet">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'omzet', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Periode</th>
                                    <th class="px-6 py-4 text-center">Transaksi</th>
                                    <th class="px-6 py-4 text-right">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($summary as $rev)
                                <tr>
                                    <td class="px-6 py-4 font-bold">
                                        @if($isDaily)
                                            {{ \Carbon\Carbon::parse($rev->period)->translatedFormat('d F Y') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($rev->period)->translatedFormat('F Y') }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">{{ $rev->total_transactions }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($rev->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Tabel Detail Transaksi (Buku Besar) -->
                    <div class="p-6 border-t border-slate-100">
                        <h4 class="font-bold text-lg text-slate-800 mb-4">Rincian Transaksi (Ledger)</h4>
                        <div class="overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4">Tanggal & Waktu</th>
                                        <th class="px-6 py-4">No. Invoice</th>
                                        <th class="px-6 py-4">Pelanggan</th>
                                        <th class="px-6 py-4">Detail Item</th>
                                        <th class="px-6 py-4">Kasir / Admin</th>
                                        <th class="px-6 py-4 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($data as $trx)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($trx->created_at)->translatedFormat('d M Y H:i') }}</td>
                                        <td class="px-6 py-4 font-mono text-xs text-slate-500">{{ $trx->invoice_code }}</td>
                                        <td class="px-6 py-4 font-bold">{{ $trx->booking->customer_name ?? $trx->customer->name ?? 'Pelanggan Umum' }}</td>
                                        <td class="px-6 py-4">
                                            <ul class="list-disc list-inside text-xs text-slate-600">
                                                @foreach($trx->items as $item)
                                                    <li>
                                                        {{ $item->service->name ?? $item->product->name ?? 'Item Terhapus' }} ({{ $item->qty }}x)
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="px-6 py-4">{{ $trx->user->name ?? '-' }}</td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">Tidak ada transaksi pada periode ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'kinerja')
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Kinerja Karyawan</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="kinerja">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'kinerja', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Nama Karyawan</th>
                                    <th class="px-6 py-4 text-center">Total Layanan Selesai</th>
                                    <th class="px-6 py-4 text-right">Total Omzet Kinerja</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($summary as $emp)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $emp->user->name }}</td>
                                    <td class="px-6 py-4 text-center">{{ $emp->total_services }} Pelayanan</td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($emp->total_generated, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Tabel Log Aktivitas Kinerja -->
                    <div class="p-6 border-t border-slate-100">
                        <h4 class="font-bold text-lg text-slate-800 mb-4">Log Aktivitas Karyawan Terperinci</h4>
                        
                        <div class="space-y-4">
                            @forelse($data as $userId => $reports)
                                @php $employeeName = $reports->first()->user->name ?? 'Karyawan (Dihapus)'; @endphp
                                <div class="border border-slate-200 rounded-xl overflow-hidden" x-data="{ open: true }">
                                    <div class="bg-slate-50 px-6 py-4 cursor-pointer flex justify-between items-center" @click="open = !open">
                                        <h5 class="font-bold text-slate-800">{{ $employeeName }} <span class="text-slate-400 font-normal text-sm ml-2">({{ count($reports) }} aktivitas)</span></h5>
                                        <svg :class="{'rotate-180': open}" class="w-5 h-5 text-slate-400 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                    </div>
                                    <div x-show="open" class="overflow-x-auto">
                                        <table class="w-full text-left text-sm">
                                            <thead class="bg-white text-slate-400 font-bold uppercase text-xs border-y border-slate-100">
                                                <tr>
                                                    <th class="px-6 py-3">Tanggal & Waktu</th>
                                                    <th class="px-6 py-3">Pelanggan</th>
                                                    <th class="px-6 py-3">Layanan yang Diberikan</th>
                                                    <th class="px-6 py-3 text-right">Nilai / Omzet</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-50 bg-white">
                                                @foreach($reports as $rep)
                                                <tr class="hover:bg-slate-50">
                                                    <td class="px-6 py-3">{{ \Carbon\Carbon::parse($rep->verified_at)->translatedFormat('d M Y H:i') }}</td>
                                                    <td class="px-6 py-3 font-medium">{{ $rep->booking->customer_name ?? 'Pelanggan Umum' }}</td>
                                                    <td class="px-6 py-3">{{ $rep->service->name ?? 'Layanan Dihapus' }}</td>
                                                    <td class="px-6 py-3 text-right text-emerald-600 font-bold">Rp {{ number_format($rep->price, 0, ',', '.') }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-slate-500 border border-slate-200 rounded-xl bg-slate-50">
                                    Tidak ada catatan kinerja pada periode ini.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                @elseif($tab === 'stok')
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Kartu Stok Historis</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2 flex-wrap">
                                <input type="hidden" name="tab" value="stok">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <select name="stock_status" class="text-sm border-slate-200 rounded-lg py-1.5 w-32">
                                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Stok</option>
                                    <option value="menipis" {{ $status === 'menipis' ? 'selected' : '' }}>Sisa Menipis (1-5)</option>
                                    <option value="habis" {{ $status === 'habis' ? 'selected' : '' }}>Sisa Habis (0)</option>
                                </select>
                                <select name="sort_by" class="text-sm border-slate-200 rounded-lg py-1.5 w-28">
                                    <option value="lowest" {{ $sort === 'lowest' ? 'selected' : '' }}>Terendah</option>
                                    <option value="highest" {{ $sort === 'highest' ? 'selected' : '' }}>Tertinggi</option>
                                    <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>A-Z</option>
                                </select>
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Urutkan</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'stok', 'start_date' => $startDate, 'end_date' => $endDate, 'stock_status' => $status, 'sort_by' => $sort]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition mt-2 sm:mt-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Barang</th>
                                    <th class="px-6 py-4 text-center">Stok Awal</th>
                                    <th class="px-6 py-4 text-center text-emerald-600">Masuk (In)</th>
                                    <th class="px-6 py-4 text-center text-red-500">Keluar (Out)</th>
                                    <th class="px-6 py-4 text-center">Stok Akhir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($data as $stock)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $stock->name }}</td>
                                    <td class="px-6 py-4 text-center text-slate-400">{{ $stock->opening_stock }}</td>
                                    <td class="px-6 py-4 text-center text-emerald-600 font-bold">+{{ $stock->in_stock }}</td>
                                    <td class="px-6 py-4 text-center text-red-500 font-bold">{{ $stock->out_stock }}</td>
                                    <td class="px-6 py-4 text-center font-black text-lg {{ $stock->closing_stock <= 5 ? 'text-red-500' : 'text-slate-800' }}">{{ abs($stock->closing_stock) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'top_services')
                <!-- Top Services Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Layanan Terlaris</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="top_services">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'top_services', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1">
                            <canvas id="topServicesChart"></canvas>
                        </div>
                        <div class="md:col-span-2 overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4 w-16 text-center">#</th>
                                        <th class="px-6 py-4">Layanan</th>
                                        <th class="px-6 py-4 text-center">Jumlah Dipesan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($data as $index => $item)
                                    <tr>
                                        <td class="px-6 py-4 text-center font-bold text-slate-400">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 font-bold">{{ $item->service->name ?? 'Layanan Terhapus' }}</td>
                                        <td class="px-6 py-4 text-center">{{ $item->total_qty }}x</td>
                                    </tr>
                                    @endforeach
                                    @if(count($data) === 0)
                                    <tr><td colspan="3" class="px-6 py-8 text-center text-slate-500">Tidak ada data di periode ini.</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'top_customers')
                <!-- Top Customers Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Pelanggan Loyal</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="top_customers">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'top_customers', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4 w-16 text-center">#</th>
                                    <th class="px-6 py-4">Nama Pelanggan</th>
                                    <th class="px-6 py-4">No. HP</th>
                                    <th class="px-6 py-4">Alamat</th>
                                    <th class="px-6 py-4 text-center">Total Kunjungan</th>
                                    <th class="px-6 py-4 text-right">Total Belanja</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($data as $index => $cust)
                                <tr>
                                    <td class="px-6 py-4 text-center font-bold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 font-bold">{{ $cust->customer->name ?? 'Pelanggan Umum' }}</td>
                                    <td class="px-6 py-4">{{ $cust->customer->phone ?? '-' }}</td>
                                    <td class="px-6 py-4 text-xs text-slate-500">{{ $cust->customer->address ?? '-' }}</td>
                                    <td class="px-6 py-4 text-center font-bold">{{ $cust->total_visits }}x</td>
                                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($cust->total_spent, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'busiest_days')
                <!-- Busiest Days Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Tren Hari Sibuk</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="busiest_days">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'busiest_days', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="mb-8 h-64 w-full flex justify-center">
                            <canvas id="busiestDaysChart"></canvas>
                        </div>
                        <div class="overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4">Hari</th>
                                        <th class="px-6 py-4 text-center">Total Kunjungan</th>
                                        <th class="px-6 py-4 text-right">Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @php
                                        $hariIndo = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                                    @endphp
                                    @foreach($data as $day)
                                    <tr>
                                        <td class="px-6 py-4 font-bold">{{ $hariIndo[$day->day_name] ?? $day->day_name }}</td>
                                        <td class="px-6 py-4 text-center">{{ $day->total_visits }}</td>
                                        <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($day->total_revenue, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'stock_movement')
                <!-- Stock Movement Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Mutasi Stok Barang</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="stock_movement">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'stock_movement', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4">Nama Barang</th>
                                    <th class="px-6 py-4 text-center">Stok Masuk (In)</th>
                                    <th class="px-6 py-4 text-center">Stok Keluar (Out)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($data as $mov)
                                <tr>
                                    <td class="px-6 py-4 font-bold">{{ $mov->product->name ?? 'Barang Terhapus' }}</td>
                                    <td class="px-6 py-4 text-center text-emerald-600 font-bold">+{{ $mov->total_in }}</td>
                                    <td class="px-6 py-4 text-center text-red-500 font-bold">{{ $mov->total_out }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @elseif($tab === 'equipment_assets')
                <!-- Equipment Assets Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Kondisi Aset Peralatan</h3>
                            <p class="text-xs text-slate-500">Berdasarkan tanggal penambahan: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2 flex-wrap">
                                <input type="hidden" name="tab" value="equipment_assets">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'equipment_assets', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1">
                            <canvas id="equipmentChart"></canvas>
                        </div>
                        <div class="md:col-span-2 overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4">Kondisi</th>
                                        <th class="px-6 py-4 text-center">Total Item</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($summary as $eq)
                                    <tr>
                                        <td class="px-6 py-4 font-bold">{{ $eq->condition }}</td>
                                        <td class="px-6 py-4 text-center font-bold">{{ $eq->total_qty }} Item</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tabel Detail Aset Peralatan -->
                    <div class="p-6 border-t border-slate-100">
                        <h4 class="font-bold text-lg text-slate-800 mb-4">Rincian Aset Peralatan</h4>
                        <div class="overflow-x-auto border border-slate-100 rounded-xl">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-4 w-16 text-center">#</th>
                                        <th class="px-6 py-4">Nama Barang</th>
                                        <th class="px-6 py-4">Kategori / Merek</th>
                                        <th class="px-6 py-4 text-center">Jumlah</th>
                                        <th class="px-6 py-4 text-center">Kondisi</th>
                                        <th class="px-6 py-4">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($data as $index => $item)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4 text-center font-bold text-slate-400">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 font-bold">{{ $item->name }}</td>
                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $item->category->name ?? 'Tanpa Kategori' }}
                                            @if($item->brand) <br><span class="text-xs text-slate-400 border border-slate-200 rounded px-1">{{ $item->brand }}</span> @endif
                                        </td>
                                        <td class="px-6 py-4 text-center font-medium">{{ $item->qty }}</td>
                                        <td class="px-6 py-4 text-center">
                                            @if(strtolower($item->condition) == 'baik')
                                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded text-xs font-bold">{{ $item->condition }}</span>
                                            @elseif(strtolower($item->condition) == 'rusak')
                                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs font-bold">{{ $item->condition }}</span>
                                            @else
                                                <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded text-xs font-bold">{{ $item->condition }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-xs text-slate-500">{{ Str::limit($item->description ?? '-', 50) }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">Tidak ada data aset pada periode ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'profit_loss')
                <!-- Profit Loss Tab -->
                <div>
                    <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800">Laporan Laba Rugi</h3>
                            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <form action="{{ route('reports.index') }}" method="GET" class="flex items-center gap-2">
                                <input type="hidden" name="tab" value="profit_loss">
                                <input type="text" name="start_date" value="{{ $startDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="Start">
                                <span class="text-slate-400 text-sm">-</span>
                                <input type="text" name="end_date" value="{{ $endDate }}" class="report-datepicker text-sm border-slate-200 rounded-lg w-28 py-1.5" placeholder="End">
                                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg shadow hover:bg-slate-700 transition">Filter</button>
                            </form>
                            <a href="{{ route('reports.print', ['type' => 'profit_loss', 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="flex items-center gap-2 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg shadow hover:bg-emerald-700 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg> Cetak PDF
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-emerald-50 rounded-2xl p-6 border border-emerald-100 text-center">
                                <p class="text-emerald-600 text-sm font-bold mb-1">Total Pendapatan (Omzet)</p>
                                <h3 class="text-3xl font-black text-emerald-700">Rp {{ number_format($data['revenue'], 0, ',', '.') }}</h3>
                            </div>
                            <div class="bg-red-50 rounded-2xl p-6 border border-red-100 text-center">
                                <p class="text-red-600 text-sm font-bold mb-1">Total Pengeluaran (Operasional)</p>
                                <h3 class="text-3xl font-black text-red-700">Rp {{ number_format($data['expense'], 0, ',', '.') }}</h3>
                            </div>
                            <div class="{{ $data['profit'] >= 0 ? 'bg-blue-50 border-blue-100' : 'bg-orange-50 border-orange-100' }} rounded-2xl p-6 border text-center">
                                <p class="{{ $data['profit'] >= 0 ? 'text-blue-600' : 'text-orange-600' }} text-sm font-bold mb-1">Laba Bersih</p>
                                <h3 class="text-3xl font-black {{ $data['profit'] >= 0 ? 'text-blue-700' : 'text-orange-700' }}">Rp {{ number_format($data['profit'], 0, ',', '.') }}</h3>
                            </div>
                        </div>

                        <!-- Detail Laba Rugi -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Tabel Rincian Pendapatan -->
                            <div class="border border-slate-100 rounded-xl overflow-hidden">
                                <div class="bg-emerald-50 px-6 py-4 border-b border-emerald-100">
                                    <h4 class="font-bold text-emerald-800">Rincian Pendapatan (Omzet)</h4>
                                </div>
                                <div class="overflow-x-auto max-h-96">
                                    <table class="w-full text-left text-sm">
                                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs sticky top-0">
                                            <tr>
                                                <th class="px-6 py-3">Tanggal</th>
                                                <th class="px-6 py-3">Sumber Pendapatan</th>
                                                <th class="px-6 py-3 text-right">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-50">
                                            @forelse($data['revenue_details'] as $rev)
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-3 text-xs text-slate-500">{{ \Carbon\Carbon::parse($rev->created_at)->translatedFormat('d M Y') }}</td>
                                                <td class="px-6 py-3 font-bold">{{ $rev->booking->customer_name ?? $rev->customer->name ?? 'Pelanggan Umum' }} <br><span class="text-xs font-normal text-slate-400">{{ $rev->invoice_code }}</span></td>
                                                <td class="px-6 py-3 text-right font-bold text-emerald-600">Rp {{ number_format($rev->total_amount, 0, ',', '.') }}</td>
                                            </tr>
                                            @empty
                                            <tr><td colspan="3" class="px-6 py-6 text-center text-slate-500">Tidak ada data pendapatan.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Tabel Rincian Pengeluaran -->
                            <div class="border border-slate-100 rounded-xl overflow-hidden">
                                <div class="bg-red-50 px-6 py-4 border-b border-red-100">
                                    <h4 class="font-bold text-red-800">Rincian Pengeluaran</h4>
                                </div>
                                <div class="overflow-x-auto max-h-96">
                                    <table class="w-full text-left text-sm">
                                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs sticky top-0">
                                            <tr>
                                                <th class="px-6 py-3">Tanggal</th>
                                                <th class="px-6 py-3">Keterangan</th>
                                                <th class="px-6 py-3 text-right">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-50">
                                            @forelse($data['expense_details'] as $exp)
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-3 text-xs text-slate-500">{{ \Carbon\Carbon::parse($exp->date)->translatedFormat('d M Y') }}</td>
                                                <td class="px-6 py-3 font-bold">{{ $exp->description ?? 'Pengeluaran Operasional' }}</td>
                                                <td class="px-6 py-3 text-right font-bold text-red-600">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                            </tr>
                                            @empty
                                            <tr><td colspan="3" class="px-6 py-6 text-center text-slate-500">Tidak ada data pengeluaran.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        @if($tab === 'top_services' && count($data) > 0)
                            new Chart(document.getElementById('topServicesChart'), {
                                type: 'doughnut',
                                data: {
                                    labels: {!! json_encode($data->map(fn($i) => $i->service->name ?? 'Lainnya')) !!},
                                    datasets: [{
                                        data: {!! json_encode($data->pluck('total_qty')) !!},
                                        backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#6366f1', '#ec4899', '#8b5cf6']
                                    }]
                                },
                                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
                            });
                        @elseif($tab === 'equipment_assets' && count($summary) > 0)
                            new Chart(document.getElementById('equipmentChart'), {
                                type: 'pie',
                                data: {
                                    labels: {!! json_encode($summary->pluck('condition')) !!},
                                    datasets: [{
                                        data: {!! json_encode($summary->pluck('total_qty')) !!},
                                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444']
                                    }]
                                },
                                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
                            });
                        @elseif($tab === 'busiest_days' && count($data) > 0)
                            @php
                                $hariIndoList = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                                $labels = $data->map(fn($d) => $hariIndoList[$d->day_name] ?? $d->day_name);
                            @endphp
                            new Chart(document.getElementById('busiestDaysChart'), {
                                type: 'bar',
                                data: {
                                    labels: {!! json_encode($labels) !!},
                                    datasets: [{
                                        label: 'Total Kunjungan',
                                        data: {!! json_encode($data->pluck('total_visits')) !!},
                                        backgroundColor: '#10b981'
                                    }]
                                },
                                options: { responsive: true, maintainAspectRatio: false }
                            });
                        @endif
                    });
                </script>

            </div>
        </div>
    </div>
</x-app-layout>