<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Barbershop') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        /* Fix Flatpickr Time Picker conflict with Tailwind Forms */
        .flatpickr-calendar input.numInput,
        .flatpickr-calendar .flatpickr-am-pm {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            height: auto !important;
            line-height: inherit !important;
            background: transparent !important;
            display: inline-block !important;
            width: auto !important;
        }
        .flatpickr-calendar .flatpickr-time {
            height: 40px !important;
            max-height: 40px !important;
            border-top: 1px solid #e2e8f0 !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="flex h-screen overflow-hidden">

        @include('layouts.navigation')

        <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">

            <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('header') {{-- Judul Halaman --}}
                </h2>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">Halo, {{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                    
                    <!-- Notification Bell -->
                    <div x-data="{ 
                            open: false, 
                            count: 0, 
                            items: [],
                            fetchNotifs() {
                                fetch('{{ route('api.notifications') }}', {
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                })
                                    .then(res => {
                                        if(res.ok) return res.json();
                                        throw new Error('Not authorized or error');
                                    })
                                    .then(data => {
                                        this.count = data.count;
                                        this.items = data.items;
                                    })
                                    .catch(err => console.log('Polling paused/error'));
                            }
                        }" 
                        x-init="fetchNotifs(); setInterval(() => fetchNotifs(), 5000);"
                        class="relative">
                        <button @click="open = !open" @click.outside="open = false" class="relative p-2 text-gray-500 hover:text-emerald-600 transition-colors focus:outline-none rounded-full hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <template x-if="count > 0">
                                <span class="absolute top-1 right-1 flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500 border-2 border-white"></span>
                                </span>
                            </template>
                        </button>

                        <!-- Dropdown -->
                        <div x-show="open" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg shadow-gray-200/50 border border-gray-100 z-50 overflow-hidden" style="display: none;">
                            
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                                <h3 class="text-sm font-bold text-gray-700">Notifikasi</h3>
                                <template x-if="count > 0">
                                    <span class="px-2 py-0.5 bg-red-100 text-red-600 text-[10px] font-bold rounded-full" x-text="count + ' Baru'"></span>
                                </template>
                            </div>

                            <div class="max-h-80 overflow-y-auto">
                                <template x-if="items.length === 0">
                                    <div class="p-6 text-center text-gray-500">
                                        <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                        <p class="text-sm font-medium">Tidak ada notifikasi baru.</p>
                                    </div>
                                </template>

                                <template x-for="item in items" :key="item.time + item.title">
                                    <a :href="item.url" class="block p-4 border-b border-gray-50 hover:bg-emerald-50 transition-colors">
                                        <p class="text-sm font-bold text-gray-800" x-text="item.title"></p>
                                        <p class="text-xs text-gray-500 mt-1" x-text="item.subtitle"></p>
                                        <p class="text-[10px] text-gray-400 mt-2" x-text="item.time"></p>
                                    </a>
                                </template>
                            </div>
                            
                            <template x-if="count > 0">
                                <div class="p-2 bg-gray-50 text-center border-t border-gray-100">
                                    <a href="{{ route('service-reports.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">Buka Halaman Tugas</a>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </header>

            <main class="w-full grow p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Global Flash Messages (Toast)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(Session::has('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ Session::get("success") }}'
            });
        @endif

        @if(Session::has('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ Session::get("error") }}'
            });
        @endif

        // Global Delete Confirmation
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form').forEach(form => {
                if (form.getAttribute('onsubmit') && form.getAttribute('onsubmit').includes('confirm')) {
                    const originalOnsubmit = form.getAttribute('onsubmit');
                    // Extract message from confirm('message')
                    let match = originalOnsubmit.match(/confirm\(['"](.*?)['"]\)/);
                    let message = match ? match[1] : 'Apakah Anda yakin ingin melakukan ini?';
                    
                    form.removeAttribute('onsubmit');
                    
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Konfirmasi',
                            text: message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#10b981', // emerald-500
                            cancelButtonColor: '#94a3b8', // slate-400
                            confirmButtonText: 'Ya, Lanjutkan!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                }
            });
        });

        // Global Flatpickr Init
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".datepicker", {
                dateFormat: "Y-m-d",
                minDate: "today",
            });
            flatpickr(".report-datepicker", {
                dateFormat: "Y-m-d",
            });
            flatpickr(".timepicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</body>
</html>