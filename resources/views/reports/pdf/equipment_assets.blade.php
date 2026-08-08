<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aset Peralatan</title>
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
                <p class="text-slate-500 mt-1 font-medium">Laporan Kondisi Aset Peralatan<br><span class="text-xs">Statistik Seluruh Peralatan</span></p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-slate-800">Tanggal Cetak</p>
                <p class="text-xs text-slate-500">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>
        
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-emerald-50 text-emerald-800 text-sm uppercase tracking-wide">
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 rounded-tl-lg">Kondisi Peralatan</th>
                    <th class="py-3 px-4 font-bold border-b border-emerald-200 text-center rounded-tr-lg">Total Item</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($summary as $eq)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="py-3 px-4 font-bold">{{ $eq->condition }}</td>
                    <td class="py-3 px-4 text-center font-bold">{{ $eq->total_qty }} Item</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3 class="text-xl font-bold text-slate-800 mt-10 mb-4">Rincian Aset Peralatan</h3>
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-600 uppercase tracking-wide text-xs">
                    <th class="py-2 px-3 font-bold border-b border-slate-200 text-center w-12">#</th>
                    <th class="py-2 px-3 font-bold border-b border-slate-200">Nama Barang</th>
                    <th class="py-2 px-3 font-bold border-b border-slate-200">Kategori / Merek</th>
                    <th class="py-2 px-3 font-bold border-b border-slate-200 text-center">Jml</th>
                    <th class="py-2 px-3 font-bold border-b border-slate-200 text-center">Kondisi</th>
                    <th class="py-2 px-3 font-bold border-b border-slate-200">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($data as $index => $item)
                <tr>
                    <td class="py-2 px-3 text-center text-xs text-slate-500 font-bold">{{ $index + 1 }}</td>
                    <td class="py-2 px-3 text-xs font-bold">{{ $item->name }}</td>
                    <td class="py-2 px-3 text-xs text-slate-500">{{ $item->category->name ?? '-' }} @if($item->brand) ({{ $item->brand }}) @endif</td>
                    <td class="py-2 px-3 text-center text-xs font-bold">{{ $item->qty }}</td>
                    <td class="py-2 px-3 text-center text-xs">{{ $item->condition }}</td>
                    <td class="py-2 px-3 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($item->description ?? '-', 40) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-4 text-center text-slate-500 text-xs">Tidak ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-12 text-center text-xs text-slate-400">
            <p>Laporan ini dicetak secara otomatis oleh sistem {{ $setting->shop_name ?? 'Barbershop' }}.</p>
        </div>
    </div>
</body>
</html>
