<x-app-layout>
    <!-- Judul Halaman -->
    <!-- x-data inisialisasi state modal untuk Alpine.js -->
    <div x-data="{ showModal: false, updateUrl: '', currentStatus: '' }">
        <h2 class="text-3xl font-bold mb-6 text-gray-900">Daftar Pesanan Masuk</h2>

    <!-- TABS FILTER -->
    <div class="flex space-x-4 mb-8">
        <a href="{{ route('dashboard', ['status' => 'semua']) }}" class="px-6 py-1.5 rounded-full text-sm font-semibold border transition {{ $status == 'semua' ? 'bg-[#b01116] text-white border-[#b01116]' : 'bg-white text-gray-500 border-gray-300 hover:border-gray-400' }}">Semua</a>
        <a href="{{ route('dashboard', ['status' => 'belum-bayar']) }}" class="px-6 py-1.5 rounded-full text-sm font-semibold border transition {{ $status == 'belum-bayar' ? 'bg-[#b01116] text-white border-[#b01116]' : 'bg-white text-gray-500 border-gray-300 hover:border-gray-400' }}">Belum Bayar</a>
        <a href="{{ route('dashboard', ['status' => 'dimasak']) }}" class="px-6 py-1.5 rounded-full text-sm font-semibold border transition {{ $status == 'dimasak' ? 'bg-[#b01116] text-white border-[#b01116]' : 'bg-white text-gray-500 border-gray-300 hover:border-gray-400' }}">Dimasak</a>
        <a href="{{ route('dashboard', ['status' => 'dikirim']) }}" class="px-6 py-1.5 rounded-full text-sm font-semibold border transition {{ $status == 'dikirim' ? 'bg-[#b01116] text-white border-[#b01116]' : 'bg-white text-gray-500 border-gray-300 hover:border-gray-400' }}">Dikirim</a>
        <a href="{{ route('dashboard', ['status' => 'selesai']) }}" class="px-6 py-1.5 rounded-full text-sm font-semibold border transition {{ $status == 'selesai' ? 'bg-[#b01116] text-white border-[#b01116]' : 'bg-white text-gray-500 border-gray-300 hover:border-gray-400' }}">Selesai</a>
    </div>

    <!-- HEADER KOLOM -->
    <div class="grid grid-cols-12 gap-4 mb-4 px-6 text-xs font-bold text-gray-400 uppercase tracking-wider">
        <div class="col-span-2">ID Pesanan</div>
        <div class="col-span-3">Penerima</div>
        <div class="col-span-3">Item</div>
        <div class="col-span-2 text-center">Total</div>
        <div class="col-span-1 text-center">Status</div>
        <div class="col-span-1 text-center">Aksi</div>
    </div>

    <!-- DAFTAR KARTU PESANAN -->
    <div class="space-y-4">
        @forelse ($orders as $order)
            <div class="bg-white border border-gray-200 rounded-xl p-6 grid grid-cols-12 gap-4 items-center shadow-sm">
                
                <!-- Kolom 1: ID -->
                <div class="col-span-2">
                    <p class="text-xl font-black text-[#b01116]">#{{ explode('-', $order->order_number)[2] ?? $order->order_number }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $order->created_at->format('H.i A, d M y') }}</p>
                </div>

                <!-- Kolom 2: Penerima -->
                <div class="col-span-3">
                    <p class="font-bold text-gray-900 text-lg">{{ $order->customer_name ?? 'Guest' }}</p>
                    <p class="text-xs text-gray-600 leading-tight mt-1">{{ $order->address_detail ?? 'Tanpa Alamat' }}</p>
                </div>

                <!-- Kolom 3: Item Pesanan -->
                <div class="col-span-3 text-sm">
                    @foreach ($order->orderDetails as $detail)
                        @php
                            // Decode opsi kustom JSON
                            $opts = $detail->custom_options ? json_decode($detail->custom_options, true) : null;
                        @endphp
                        <p class="font-bold text-gray-800">{{ $detail->menu->name }} ({{ $detail->qty }}x)</p>
                        @if($opts)
                            <p class="text-xs text-gray-500 leading-tight mb-2">
                                {{ $opts['bagian'] ?? '' }}{{ isset($opts['level']) ? ', '.$opts['level'] : '' }}{{ isset($opts['nasi']) ? ', '.$opts['nasi'] : '' }}
                            </p>
                        @endif
                    @endforeach
                    @if($order->order_notes)
                        <p class="text-xs text-gray-500 mt-2 italic">notes: {{ $order->order_notes }}</p>
                    @endif
                </div>

                <!-- Kolom 4: Total & Payment Status -->
                <div class="col-span-2 text-center flex flex-col items-center">
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    <p class="text-xs font-bold mt-1 {{ $order->payment_status == 'paid' ? 'text-green-600' : 'text-red-600' }}">
                        {{ strtoupper($order->payment_method) }}, {{ strtoupper($order->payment_status) }}
                    </p>
                </div>

                <!-- Kolom 5: Order Status Badge -->
                <div class="col-span-1 text-center flex justify-center">
                    @if($order->order_status == 'pending')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600 border border-gray-300">Belum Bayar</span>
                    @elseif($order->order_status == 'processing')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 border border-yellow-300">Dimasak</span>
                    @elseif($order->order_status == 'shipping')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-300">Dikirim</span>
                    @elseif($order->order_status == 'completed')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-300">Selesai</span>
                    @endif
                </div>

                <!-- Kolom 6: Aksi Tombol -->
                <div class="col-span-1 flex flex-col space-y-2">
                    <button @click="showModal = true; updateUrl = '{{ route('orders.updateStatus', $order->id) }}'; currentStatus = '{{ $order->order_status }}' " class="w-full bg-[#b01116] hover:bg-red-800 text-white text-xs font-bold py-1.5 rounded border border-[#b01116] flex justify-center items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        UPDATE
                    </button>
                    <a href="https://wa.me/{{ $order->wa_number }}" target="_blank" class="w-full bg-[#128C7E] hover:bg-green-700 text-white text-xs font-bold py-1.5 rounded border border-[#128C7E] flex justify-center items-center text-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        CHAT WA
                    </a>
                    @if($order->latitude && $order->longitude)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $order->latitude }},{{ $order->longitude }}" target="_blank" class="w-full bg-orange-400 hover:bg-orange-500 text-white text-xs font-bold py-1.5 rounded border border-orange-400 flex justify-center items-center text-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            LOKASI
                        </a>
                    @endif
                </div>

            </div>
        @empty
            <div class="bg-white rounded-xl p-8 text-center text-gray-500 border border-gray-200">
                Belum ada pesanan masuk di kategori ini.
            </div>
        @endforelse
    </div>

        <!-- MODAL UPDATE STATUS -->
        <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

                <!-- Background Transparan Hitam -->
                <div x-show="showModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Box Modal -->
                <div x-show="showModal" x-transition.scale class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form :action="updateUrl" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4">Update Status Pesanan</h3>
                            <p class="text-sm text-gray-500 mb-4">Pilih tahap pesanan saat ini agar pelanggan bisa melacaknya via WhatsApp.</p>

                            <select name="order_status" x-model="currentStatus" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                                <option value="pending">Belum Bayar (Pending)</option>
                                <option value="processing">Sedang Dimasak</option>
                                <option value="shipping">Sedang Dikirim (Otw)</option>
                                <option value="completed">Selesai (Diterima)</option>
                            </select>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#b01116] text-base font-medium text-white hover:bg-red-800 sm:ml-3 sm:w-auto sm:text-sm">
                                Simpan Perubahan
                            </button>
                            <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> <!-- Penutup div x-data -->

</x-app-layout>