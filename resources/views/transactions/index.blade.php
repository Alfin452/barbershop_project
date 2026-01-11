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
                    Dashboard <span class="mx-2 text-emerald-300">/</span> Transaksi
                </div>
                <h2 class="font-black text-3xl tracking-tight text-slate-800">
                    Point of <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Sales</span>
                </h2>
            </div>

            <div class="flex items-center bg-white border border-emerald-100 shadow-sm rounded-2xl px-5 py-3 transform transition-transform hover:scale-105 duration-300">
                <div class="flex-shrink-0 bg-emerald-50 text-emerald-600 p-2.5 rounded-xl mr-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Hari Ini</p>
                    <p class="text-sm font-bold text-slate-700 leading-none">
                        {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <div class="py-6" x-data="posSystem()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                class="fixed top-5 right-5 z-50 transform transition-all duration-500"
                x-transition:enter="translate-x-full opacity-0"
                x-transition:enter-end="translate-x-0 opacity-100">
                <div class="flex items-center p-4 bg-white rounded-xl shadow-2xl border-l-4 border-emerald-500">
                    <div class="mr-3 text-emerald-500">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 text-sm">Transaksi Berhasil</p>
                        <p class="text-xs text-slate-500">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-[650px]">

                    <div class="p-5 border-b border-slate-100 bg-white z-20">
                        <div class="relative group">
                            <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors pointer-events-none">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" x-model="search" placeholder="Cari layanan, barang, atau scan barcode..."
                                class="block w-full pl-12 pr-4 py-3 border-slate-200 rounded-xl bg-slate-50 text-slate-700 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500 transition-all font-medium text-sm">
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto custom-scrollbar">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-500 font-bold sticky top-0 z-10 shadow-sm text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">Item</th>
                                    <th class="px-4 py-4 w-24 text-center">Tipe</th>
                                    <th class="px-4 py-4 w-24 text-center">Stok</th>
                                    <th class="px-6 py-4 w-32 text-right">Harga</th>
                                    <th class="px-4 py-4 w-16"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($products as $product)
                                <tr x-show="matchSearch('{{ strtolower($product->name) }}')" class="hover:bg-emerald-50/50 transition-colors group">
                                    <td class="px-6 py-3">
                                        <div class="font-bold text-slate-700 text-sm">{{ $product->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">ID: {{ $product->id }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($product->type == 'service')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100">JASA</span>
                                        @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100">BARANG</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center font-mono text-xs">
                                        @if($product->type == 'goods')
                                        <span class="{{ $product->stock <= 5 ? 'text-red-500 font-bold' : 'text-slate-600' }}">{{ $product->stock }}</span>
                                        @else
                                        <span class="text-slate-300">∞</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right font-bold text-emerald-700">
                                        {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button @click="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})"
                                            class="p-2 bg-white border border-slate-200 text-slate-400 rounded-lg hover:bg-emerald-500 hover:border-emerald-500 hover:text-white shadow-sm transition-all transform active:scale-95">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-1 flex flex-col h-[650px]">
                    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden flex flex-col flex-1 relative">

                        <div class="p-6 bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-lg relative z-10">
                            <div class="flex justify-between items-end">
                                <div>
                                    <p class="text-[10px] text-emerald-100 uppercase tracking-wider font-bold mb-1">Total Tagihan</p>
                                    <h3 class="text-3xl font-black font-mono tracking-tight">Rp <span x-text="formatNumber(totalAmount)">0</span></h3>
                                </div>
                                <div class="text-right">
                                    <div class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-1 rounded-md">
                                        <span x-text="cart.length">0</span> Item
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto p-3 bg-slate-50 space-y-2">
                            <template x-if="cart.length === 0">
                                <div class="flex flex-col items-center justify-center h-full text-slate-400">
                                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">Keranjang Kosong</p>
                                </div>
                            </template>

                            <template x-for="(item, index) in cart" :key="item.id">
                                <div class="bg-white p-3 rounded-xl border border-slate-100 shadow-sm flex justify-between items-center group hover:border-emerald-200 transition-colors">
                                    <div class="flex-1 min-w-0 pr-2">
                                        <div class="font-bold text-sm text-slate-700 truncate" x-text="item.name"></div>
                                        <div class="text-[10px] text-slate-400 font-mono">@ Rp <span x-text="formatNumber(item.price)"></span></div>
                                    </div>
                                    <div class="flex items-center gap-2 bg-slate-100 rounded-lg p-1">
                                        <button @click="decreaseQty(index)" class="w-5 h-5 rounded bg-white text-slate-500 hover:text-red-600 shadow-sm flex items-center justify-center font-bold text-xs">-</button>
                                        <span class="text-xs font-bold w-4 text-center text-slate-700" x-text="item.qty"></span>
                                        <button @click="increaseQty(index)" class="w-5 h-5 rounded bg-white text-slate-500 hover:text-emerald-600 shadow-sm flex items-center justify-center font-bold text-xs">+</button>
                                    </div>
                                    <div class="w-20 text-right font-bold text-sm text-slate-800" x-text="formatNumber(item.price * item.qty)"></div>
                                </div>
                            </template>
                        </div>

                        <div class="p-5 bg-white border-t border-slate-200 z-10">
                            <form method="POST" action="{{ route('transactions.store') }}" @submit.prevent="submitTransaction($event)">
                                @csrf
                                <template x-for="(item, i) in cart">
                                    <input type="hidden" :name="'cart['+i+'][id]'" :value="item.id">
                                </template>
                                <template x-for="(item, i) in cart">
                                    <input type="hidden" :name="'cart['+i+'][qty]'" :value="item.qty">
                                </template>
                                <input type="hidden" name="total_amount" :value="totalAmount">

                                <div class="mb-5 relative">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Uang Tunai (Rp)</label>

                                    <input type="hidden" name="pay_amount" x-model="payAmount">

                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-slate-400 font-bold">Rp</span>
                                        </div>
                                        <input type="text" x-model="displayPayAmount" @input="formatInputUang($event)"
                                            class="w-full pl-12 pr-4 py-3 text-right font-black text-xl border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 bg-slate-50 text-slate-800 tracking-wide"
                                            placeholder="0">
                                    </div>
                                </div>

                                <div class="flex justify-between items-center mb-5 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Kembalian</span>
                                    <span class="font-black text-lg" :class="changeAmount >= 0 ? 'text-emerald-600' : 'text-red-500'">
                                        Rp <span x-text="formatNumber(changeAmount)">0</span>
                                    </span>
                                </div>

                                <button type="submit" :disabled="cart.length === 0 || payAmount < totalAmount"
                                    class="w-full py-4 rounded-xl font-bold text-white transition-all shadow-lg shadow-emerald-200 transform active:scale-95 flex justify-center items-center gap-2"
                                    :class="cart.length > 0 && payAmount >= totalAmount ? 'bg-slate-900 hover:bg-emerald-600' : 'bg-slate-200 text-slate-400 cursor-not-allowed shadow-none'">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    <span>PROSES & CETAK</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-8 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-white">
                    <div>
                        <h3 class="font-bold text-slate-800 text-md">Transaksi Hari Ini</h3>
                        <p class="text-xs text-slate-400">Rekap pemasukan harian</p>
                    </div>
                    <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-lg text-[10px] font-bold border border-emerald-100">{{ $todayTransactions->count() }} Invoice</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase bg-slate-50 text-slate-500 font-bold tracking-wider">
                            <tr>
                                <th class="px-6 py-4">No Invoice</th>
                                <th class="px-4 py-4">Waktu</th>
                                <th class="px-4 py-4">Kasir</th>
                                <th class="px-4 py-4 text-right">Total</th>
                                <th class="px-4 py-4 text-right">Tunai</th>
                                <th class="px-4 py-4 text-right">Kembali</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($todayTransactions as $trx)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="px-6 py-3 font-mono font-bold text-slate-700 text-xs">{{ $trx->invoice_code }}</td>

                                <td class="px-4 py-3 text-slate-500 font-medium text-xs">
                                    {{ $trx->created_at->format('H:i') }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-5 h-5 rounded-full bg-slate-200 flex items-center justify-center text-[9px] font-bold text-slate-600">
                                            {{ substr($trx->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-slate-600 font-medium text-xs">{{ $trx->user->name }}</span>
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-right font-black text-emerald-600 text-xs">
                                    Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right text-slate-500 text-xs font-medium">
                                    {{ number_format($trx->pay_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right text-slate-400 text-xs">
                                    {{ number_format($trx->change_amount, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-3 text-center">
                                    <a href="{{ route('transactions.print', $trx->id) }}" target="_blank"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-slate-200 text-slate-600 text-[10px] font-bold rounded-lg hover:bg-slate-800 hover:text-white hover:border-slate-800 transition-all shadow-sm">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                        Struk
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-10 h-10 text-slate-200 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                        </svg>
                                        <span class="text-xs">Belum ada transaksi hari ini.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function posSystem() {
            return {
                search: '',
                cart: [],
                payAmount: 0,
                displayPayAmount: '',

                addToCart(id, name, price) {
                    let existingItem = this.cart.find(item => item.id === id);
                    if (existingItem) {
                        existingItem.qty++;
                    } else {
                        this.cart.push({
                            id: id,
                            name: name,
                            price: price,
                            qty: 1
                        });
                    }
                },

                increaseQty(index) {
                    this.cart[index].qty++;
                },
                decreaseQty(index) {
                    if (this.cart[index].qty > 1) this.cart[index].qty--;
                    else this.cart.splice(index, 1);
                },

                get totalAmount() {
                    return this.cart.reduce((total, item) => total + (item.price * item.qty), 0);
                },
                get changeAmount() {
                    return this.payAmount - this.totalAmount;
                },

                matchSearch(name) {
                    return name.includes(this.search.toLowerCase());
                },
                formatNumber(num) {
                    return new Intl.NumberFormat('id-ID').format(num);
                },

                // LOGIC UANG TUNAI BER-TITIK
                formatInputUang(event) {
                    let value = event.target.value.replace(/[^0-9]/g, '');
                    this.payAmount = value ? parseInt(value) : 0;
                    this.displayPayAmount = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                },

                submitTransaction(event) {
                    if (this.cart.length === 0) return;
                    if (this.payAmount < this.totalAmount) {
                        alert('Pembayaran kurang!');
                        return;
                    }
                    event.target.submit();
                }
            }
        }
    </script>
</x-app-layout>