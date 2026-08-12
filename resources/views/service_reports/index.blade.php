<x-app-layout>
    @section('header', Auth::user()->role === 'admin' ? 'Verifikasi Kinerja Karyawan' : 'Input Pekerjaan')

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-between items-center">
                <p class="text-slate-500 text-sm hidden md:block">
                    {{ Auth::user()->role === 'admin' ? 'Setujui atau tolak laporan pekerjaan yang disubmit oleh karyawan.' : 'Catat pekerjaan/layanan yang baru saja Anda selesaikan.' }}
                </p>
                @if(Auth::user()->role !== 'admin')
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
            @endif

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 {{ Auth::user()->role !== 'admin' ? 'mt-8' : '' }}">
                <h3 class="text-lg font-black text-slate-800">Riwayat Kinerja</h3>
                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                    <input type="text" id="searchReport" placeholder="{{ Auth::user()->role === 'admin' ? 'Cari Karyawan...' : 'Cari Layanan/Pelanggan...' }}" class="border-slate-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500 w-full sm:w-48">
                    <select id="statusFilter" class="border-slate-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500 w-full sm:w-auto">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="verified">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                    <input type="text" id="dateFilter" placeholder="Pilih Tanggal..." class="report-datepicker bg-white border-slate-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500 w-full sm:w-auto">
                </div>
            </div>

            <div id="admin-reports-container">
                @include('service_reports._admin_reports_table')
            </div>

        </div>
    </div>

    @if(Auth::user()->role !== 'admin')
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
            const search = document.getElementById('searchReport') ? document.getElementById('searchReport').value : '';
            const status = document.getElementById('statusFilter') ? document.getElementById('statusFilter').value : '';
            const date = document.getElementById('dateFilter') ? document.getElementById('dateFilter').value : '';
            
            const params = new URLSearchParams({ search, status, date });

            fetch(`{{ route("api.admin.service-reports") }}?${params.toString()}`, {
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

        // Trigger fetch immediately when filters change
        ['searchReport', 'statusFilter', 'dateFilter'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', fetchAdminReports);
                el.addEventListener('change', fetchAdminReports);
            }
        });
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

        function fetchEmployeeReports() {
            const search = document.getElementById('searchReport') ? document.getElementById('searchReport').value : '';
            const status = document.getElementById('statusFilter') ? document.getElementById('statusFilter').value : '';
            const date = document.getElementById('dateFilter') ? document.getElementById('dateFilter').value : '';
            
            const params = new URLSearchParams({ search, status, date });

            fetch(`{{ route("api.employee.service-reports") }}?${params.toString()}`, {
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
                            if(!document.body.classList.contains('swal2-shown')) {
                                container.innerHTML = data.html;
                            }
                        }
                    }
                })
                .catch(error => console.error('Error fetching employee reports:', error));
        }

        setInterval(fetchPendingTasks, 5000); // Check every 5 seconds

        // Trigger fetch immediately when filters change
        ['searchReport', 'statusFilter', 'dateFilter'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', fetchEmployeeReports);
                el.addEventListener('change', fetchEmployeeReports);
            }
        });
        @endif
    </script>
</x-app-layout>
