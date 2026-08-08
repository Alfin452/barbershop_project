<!DOCTYPE html>
<html>
<head>
    <title>Laporan Laba Rugi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page { size: A4 portrait; margin: 15mm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; background-color: white !important; }
            .no-print { display: none; }
            .shadow-sm { box-shadow: none !important; border: none !important; }
            .max-w-4xl { max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body onload="setTimeout(() => window.print(), 500)" class="bg-slate-50 text-slate-800 font-sans antialiased p-8 print:p-0 print:bg-white">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-slate-200 print:max-w-none print:shadow-none print:border-0 print:rounded-none print:p-0">
        <div class="border-b-2 border-emerald-500 pb-6 mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-emerald-600">{{ $setting->shop_name ?? 'Barbershop' }}</h1>
                <p class="text-slate-500 mt-1 font-medium">Laporan Laba Rugi Bersih<br><span class="text-xs">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</span></p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-slate-800">Tanggal Cetak</p>
                <p class="text-xs text-slate-500">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>
        
        <div class="mt-8">
            <h2 class="text-xl font-bold border-b border-emerald-100 pb-2 mb-4 text-slate-800">Ringkasan Laba Rugi</h2>
            
            <table class="w-full text-left text-sm mb-8">
                <tbody>
                    <tr class="border-b border-slate-100">
                        <td class="py-3 px-4 text-slate-600 font-medium">Total Pendapatan (Omzet)</td>
                        <td class="py-3 px-4 text-right font-bold text-emerald-600">Rp {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="py-3 px-4 text-slate-600 font-medium">Total Pengeluaran (Operasional)</td>
                        <td class="py-3 px-4 text-right font-bold text-red-500">Rp {{ number_format($data['expense'], 0, ',', '.') }}</td>
                    </tr>
                    <tr class="bg-slate-50">
                        <td class="py-4 px-4 text-lg font-black text-slate-800">LABA BERSIH</td>
                        <td class="py-4 px-4 text-right text-lg font-black {{ $data['profit'] >= 0 ? 'text-blue-600' : 'text-orange-600' }}">
                            Rp {{ number_format($data['profit'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex gap-8">
            <div class="flex-1">
                <h3 class="text-md font-bold text-slate-800 border-b border-emerald-500 pb-2 mb-4">Rincian Pendapatan (Omzet)</h3>
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-emerald-50 text-emerald-800 uppercase tracking-wide">
                            <th class="py-2 px-2 font-bold border-b border-emerald-200">Tanggal</th>
                            <th class="py-2 px-2 font-bold border-b border-emerald-200">Sumber</th>
                            <th class="py-2 px-2 font-bold border-b border-emerald-200 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($data['revenue_details'] as $rev)
                        <tr>
                            <td class="py-2 px-2 text-slate-500">{{ \Carbon\Carbon::parse($rev->created_at)->translatedFormat('d M Y') }}</td>
                            <td class="py-2 px-2 font-bold">{{ $rev->booking->customer_name ?? $rev->customer->name ?? 'Pelanggan Umum' }}</td>
                            <td class="py-2 px-2 text-right font-bold text-emerald-600">Rp {{ number_format($rev->total_amount, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-2 px-2 text-center text-slate-400">Tidak ada pendapatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex-1">
                <h3 class="text-md font-bold text-slate-800 border-b border-red-500 pb-2 mb-4">Rincian Pengeluaran</h3>
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-red-50 text-red-800 uppercase tracking-wide">
                            <th class="py-2 px-2 font-bold border-b border-red-200">Tanggal</th>
                            <th class="py-2 px-2 font-bold border-b border-red-200">Keterangan</th>
                            <th class="py-2 px-2 font-bold border-b border-red-200 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($data['expense_details'] as $exp)
                        <tr>
                            <td class="py-2 px-2 text-slate-500">{{ \Carbon\Carbon::parse($exp->date)->translatedFormat('d M Y') }}</td>
                            <td class="py-2 px-2 font-bold">{{ $exp->description ?? 'Pengeluaran' }}</td>
                            <td class="py-2 px-2 text-right font-bold text-red-600">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-2 px-2 text-center text-slate-400">Tidak ada pengeluaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-12 text-center text-xs text-slate-400">
            <p>Laporan ini dicetak secara otomatis oleh sistem {{ $setting->shop_name ?? 'Barbershop' }}.</p>
        </div>
    </div>
</body>
</html>
