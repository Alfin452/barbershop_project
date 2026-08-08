<x-app-layout>
    @section('header', Auth::user()->role === 'admin' ? 'Verifikasi Kinerja Karyawan' : 'Input Pekerjaan')

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-between items-center">
                <p class="text-slate-500 text-sm hidden md:block">
                    {{ Auth::user()->role === 'admin' ? 'Setujui atau tolak laporan pekerjaan yang disubmit oleh karyawan.' : 'Catat pekerjaan/layanan yang baru saja Anda selesaikan.' }}
                </p>
                
                @if(Auth::user()->role !== 'admin')
                <button onclick="document.getElementById('addReportModal').classList.remove('hidden')" 
                    class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition-all shadow-sm flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Input Pekerjaan
                </button>
                @endif
            </div>

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl relative flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if(Auth::user()->role !== 'admin')
                <div id="pending-tasks-container">
                    @include('service_reports._pending_tasks')
                </div>
            @else
                <h3 class="text-lg font-black text-slate-800 mb-4">Riwayat Kinerja</h3>
            @endif

            <div id="admin-reports-container">
                @include('service_reports._admin_reports_table')
            </div>

        </div>
    </div>

    @if(Auth::user()->role !== 'admin')
    <!-- Modal Input Pekerjaan -->
    <div id="addReportModal" class="fixed inset-0 z-50 hidden bg-emerald-900/40 backdrop-blur-sm overflow-y-auto h-full w-full flex items-center justify-center">
        <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-xl border border-emerald-100">
            <div class="flex items-center justify-between p-5 border-b border-emerald-50">
                <h3 class="text-lg font-black text-emerald-900">Input Pekerjaan</h3>
                <button onclick="document.getElementById('addReportModal').classList.add('hidden')" class="text-emerald-400 hover:text-emerald-600 hover:bg-emerald-50 p-1.5 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form action="{{ route('service-reports.store') }}" method="POST" class="p-5">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-emerald-900 mb-1.5">Pilih Layanan</label>
                        <select name="service_id" required class="w-full bg-emerald-50/50 border border-emerald-200 text-emerald-900 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-2.5">
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->id }}">{{ $svc->name }} - Rp {{ number_format($svc->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-emerald-600 mt-2">Harga otomatis mengikuti tarif master data layanan.</p>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="document.getElementById('addReportModal').classList.add('hidden')" class="w-full px-4 py-2.5 text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="w-full px-4 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-lg shadow-emerald-200 transition-colors">Submit Laporan</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Detail Pesanan -->
    <div id="bookingDetailsModal" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-sm overflow-y-auto h-full w-full flex items-center justify-center opacity-0 transition-opacity duration-300">
        <div class="relative w-full max-w-md mx-4 bg-white rounded-3xl shadow-xl border border-slate-100 scale-95 transition-transform duration-300">
            <div class="flex items-center justify-between p-6 border-b border-slate-50">
                <h3 class="text-xl font-black text-slate-800">Detail Pesanan</h3>
                <button onclick="closeBookingDetails()" class="text-slate-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                    <div class="mb-3">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Pelanggan</p>
                        <p class="text-base font-bold text-slate-800" id="detailName">-</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">No. HP / WA</p>
                            <p class="text-sm font-semibold text-slate-700" id="detailPhone">-</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Waktu</p>
                            <p class="text-sm font-semibold text-slate-700" id="detailTime">-</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Daftar Layanan</p>
                    <ul id="detailServices" class="space-y-2 text-sm font-medium text-slate-700"></ul>
                </div>
                
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Daftar Produk</p>
                    <ul id="detailProducts" class="space-y-2 text-sm font-medium text-slate-700"></ul>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                    <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Total Pembayaran</p>
                    <p class="text-xl font-black text-emerald-600" id="detailTotal">Rp 0</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const servicesMap = @json($services->pluck('name', 'id'));
        const productsMap = @json($products->pluck('name', 'id'));
        
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        function showBookingDetails(data) {
            document.getElementById('detailName').innerText = data.name;
            document.getElementById('detailPhone').innerText = data.phone;
            document.getElementById('detailTime').innerText = data.time;
            document.getElementById('detailTotal').innerText = 'Rp ' + formatRupiah(data.total);
            
            const servicesList = document.getElementById('detailServices');
            servicesList.innerHTML = '';
            if (data.services.length === 0) {
                servicesList.innerHTML = '<li class="text-slate-400 italic">Tidak ada layanan</li>';
            } else {
                data.services.forEach(id => {
                    servicesList.innerHTML += `<li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> ${servicesMap[id] || 'Layanan tidak diketahui'}</li>`;
                });
            }

            const productsList = document.getElementById('detailProducts');
            productsList.innerHTML = '';
            if (data.products.length === 0) {
                productsList.innerHTML = '<li class="text-slate-400 italic">Tidak ada produk</li>';
            } else {
                data.products.forEach(id => {
                    productsList.innerHTML += `<li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> ${productsMap[id] || 'Produk tidak diketahui'}</li>`;
                });
            }

            const modal = document.getElementById('bookingDetailsModal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-95');
            }, 10);
        }

        function closeBookingDetails() {
            const modal = document.getElementById('bookingDetailsModal');
            modal.classList.add('opacity-0');
            modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        @if(Auth::user()->role === 'admin')
        // AJAX Polling for Admin Service Reports
        function fetchAdminReports() {
            fetch('{{ route("api.admin.service-reports") }}', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if(response.ok) return response.json();
                    throw new Error('Not authorized');
                })
                .then(data => {
                    if(data.html) {
                        const container = document.getElementById('admin-reports-container');
                        if(container.innerHTML !== data.html) {
                            // Cek jika sedang ada konfirmasi SweetAlert terbuka, agar tidak tertutup karena re-render
                            if(!document.body.classList.contains('swal2-shown')) {
                                container.innerHTML = data.html;
                            }
                        }
                    }
                })
                .catch(error => console.error('Error fetching admin reports:', error));
        }

        setInterval(fetchAdminReports, 5000);
        @else
        // AJAX Polling for Employee Pending Tasks
        function fetchPendingTasks() {
            fetch('{{ route("api.pending-tasks") }}', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if(response.ok) return response.json();
                    throw new Error('Not authorized');
                })
                .then(data => {
                    if(data.html) {
                        const container = document.getElementById('pending-tasks-container');
                        if(container.innerHTML !== data.html) {
                            if(!document.body.classList.contains('swal2-shown')) {
                                container.innerHTML = data.html;
                            }
                        }
                    }
                })
                .catch(error => console.error('Error fetching tasks:', error));
        }

        setInterval(fetchPendingTasks, 5000); // Check every 5 seconds
        @endif
    </script>
</x-app-layout>
