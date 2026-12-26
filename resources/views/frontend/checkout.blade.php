<x-customer-layout>
    <!-- Masukkan Pustaka Peta Gratis (Leaflet.js) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Bungkus seluruh halaman dengan Alpine.js checkoutLogic -->
    <div x-data="checkoutLogic()" class="bg-gray-100 min-h-screen pb-24 relative">
        
        <!-- Header -->
        <div class="bg-[#b01116] px-4 py-4 flex items-center sticky top-0 z-30 shadow-md">
            <a href="{{ route('frontend.index') }}" class="text-white mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-white font-lilita tracking-wide text-2xl pt-1">Rincian Pesanan</h1>
        </div>

        <form action="{{ route('frontend.processOrder') }}" method="POST" class="p-4 space-y-6">
            @csrf
            <input type="hidden" name="cart_data" value="{{ json_encode($cartData) }}">
            
            <!-- Hidden inputs untuk mengirim jarak dan harga ongkir ke database -->
            <input type="hidden" name="delivery_fee" :value="ongkir">
            <input type="hidden" name="distance_km" :value="distanceKm">

            <!-- Section Pesanan (Data Keranjang) -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-black text-gray-900 text-lg">Pesanan Kamu</h2>
                    <span class="bg-[#b01116] text-white text-xs font-bold px-3 py-1 rounded-full">{{ count($cartData) }} item</span>
                </div>
                
                <div class="space-y-3">
                    @php $grandTotal = 0; @endphp
                    @foreach($cartData as $item)
                        @php $grandTotal += $item['subtotal']; @endphp
                        <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-200 flex items-center">
                            <div class="w-16 h-16 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0 mr-3">
                                @if(isset($item['image']))
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 text-sm leading-tight">{{ $item['name'] }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    {{ $item['bagian'] ?? '' }}{{ isset($item['bagian']) && isset($item['nasi']) ? ', ' : '' }}{{ $item['nasi'] ?? '' }}
                                </p>
                                <p class="font-bold text-[#b01116] text-sm mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-yellow-500 flex items-center justify-center text-white font-black text-sm shadow-sm flex-shrink-0">
                                {{ $item['qty'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mt-3">
                    <label class="block text-xs font-bold text-gray-500 mb-2">Notes Pesanan</label>
                    <input type="text" name="order_notes" class="w-full border-gray-300 rounded-md focus:ring-[#b01116] text-sm" placeholder="Contoh: Sambalnya dipisah ya..">
                </div>
            </div>

            <!-- Detail Pengantaran & Peta -->
            <div>
                <h2 class="font-black text-gray-900 text-lg mb-3">Detail Pengantaran</h2>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Nama Penerima<span class="text-[#b01116]">*</span></label>
                        <input type="text" name="customer_name" class="w-full border-gray-300 rounded-md text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Alamat Pengantaran<span class="text-[#b01116]">*</span></label>
                        <input type="text" name="address_detail" class="w-full border-gray-300 rounded-md text-sm mb-2" required placeholder="Nama Kos / No Rumah">
                        
                        <!-- Tombol Buka Peta Interaktif -->
                        <button type="button" @click="openMapModal()" :class="distanceKm > 0 ? 'bg-green-100 border-green-300 text-green-700' : 'bg-[#d4f8d4] border-[#b2eeb2] text-[#4caf50]'" class="w-full rounded-lg py-6 flex flex-col items-center justify-center font-bold text-sm cursor-pointer border transition">
                            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span x-text="distanceKm > 0 ? 'Lokasi Tersimpan (Edit Peta)' : 'Pilih Lokasi di Maps'"></span>
                        </button>
                    </div>
                    
                    <!-- Dinamika Harga Ongkir -->
                    <div class="flex justify-between items-end pt-2">
                        <div>
                            <p class="text-[10px] text-gray-500 font-medium" x-text="distanceKm == 0 ? 'Gratis ongkir s/d 3 km' : 'Jarak dari kedai: ' + distanceKm + ' km'"></p>
                            <p class="text-sm font-bold text-gray-900">Biaya Ongkir</p>
                        </div>
                        <p class="text-sm font-bold text-[#b01116]" x-text="ongkir == 0 ? 'Gratis' : 'Rp ' + ongkir.toLocaleString('id-ID')"></p>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-between items-center py-2 px-1">
                <span class="font-bold text-gray-900">Total Harga</span>
                <!-- Menggabungkan Subtotal Belanja + Ongkir Peta -->
                <span class="font-black text-xl text-[#b01116]" x-text="'Rp ' + ({{ $grandTotal }} + ongkir).toLocaleString('id-ID')"></span>
            </div>

            <!-- Metode Pembayaran -->
            <div>
                <h2 class="font-black text-gray-900 text-lg mb-3">Metode Pembayaran</h2>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <label class="flex items-center p-4 border-b border-gray-100 cursor-pointer">
                        <input type="radio" name="payment_method" value="qris" class="w-5 h-5 text-[#b01116] focus:ring-[#b01116] border-gray-300" required>
                        <span class="ml-3 font-bold text-gray-900 text-sm">Qris</span>
                    </label>
                    <label class="flex items-center p-4 cursor-pointer">
                        <input type="radio" name="payment_method" value="cod" class="w-5 h-5 text-[#b01116] focus:ring-[#b01116] border-gray-300" required>
                        <span class="ml-3 font-bold text-gray-900 text-sm">Cash / COD</span>
                    </label>
                </div>
            </div>

            <!-- Fixed Bottom Submit -->
            <div class="fixed bottom-0 left-0 right-0 p-4 bg-white sm:max-w-md sm:mx-auto border-t border-gray-200 z-30">
                <button type="submit" class="w-full bg-[#b01116] text-white rounded-2xl py-3.5 font-bold text-base shadow-lg hover:bg-red-800 transition">Pesan Sekarang</button>
            </div>
        </form>

        <!-- ========================================== -->
        <!-- POP-UP MAPS (LEAFLET.JS)                   -->
        <!-- ========================================== -->
        <div x-show="showMap" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75 sm:max-w-md sm:mx-auto" style="display: none;" x-cloak>
            <div class="bg-white w-full h-[80vh] mt-auto rounded-t-3xl overflow-hidden flex flex-col shadow-2xl transition-transform transform" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0">
                
                <div class="p-4 bg-[#b01116] text-white flex justify-between items-center shadow-md z-10">
                    <h3 class="font-bold text-lg">Geser Pin ke Lokasimu</h3>
                    <button type="button" @click="showMap = false" class="bg-red-800 p-1.5 rounded-full hover:bg-red-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <!-- Kontainer Peta -->
                <div id="mapContainer" class="flex-1 w-full relative z-0"></div>
                
                <div class="p-5 bg-white border-t border-gray-200 z-10 shadow-[0_-4px_15px_rgba(0,0,0,0.1)]">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-gray-500 text-sm font-medium">Jarak Pengiriman:</span>
                        <span class="font-black text-[#b01116] text-lg" x-text="distanceKm + ' km'"></span>
                    </div>
                    <button type="button" @click="showMap = false" class="w-full bg-[#b01116] text-white font-bold py-3.5 rounded-xl shadow-md">Simpan Lokasi</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Logika Peta -->
    <script>
        function checkoutLogic() {
            return {
                ongkir: 0,
                distanceKm: 0,
                showMap: false,
                mapInitialized: false,
                mapMarker: null,
                
                // Koordinat Kedai (Pusat Kota Semarang sebagai contoh referensi)
                shopLat: -6.9932, 
                shopLng: 110.4203,
                
                openMapModal() {
                    this.showMap = true;
                    
                    // Delay sedikit agar Alpine selesai merender div petanya
                    setTimeout(() => {
                        if (!this.mapInitialized) {
                            // 1. Inisialisasi Peta
                            const map = L.map('mapContainer').setView([this.shopLat, this.shopLng], 14);
                            
                            // 2. Pasang Layer Jalanan (OpenStreetMap)
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '© OpenStreetMap contributors'
                            }).addTo(map);

                            // 3. Pasang Pin Kedai (Tetap)
                            L.marker([this.shopLat, this.shopLng]).addTo(map)
                                .bindPopup('<b style="color:#b01116">Kedai Geprek</b><br>Lokasi Dapur').openPopup();

                            // 4. Pasang Pin Pembeli (Bisa digeser)
                            // Munculkan pin pembeli sedikit di sebelah kedai
                            this.mapMarker = L.marker([this.shopLat - 0.003, this.shopLng + 0.003], {draggable: true}).addTo(map)
                                .bindPopup('<b>Lokasi Kamu</b><br>Geser pin ini ke rumahmu!').openPopup();

                            // 5. Event ketika pin selesai digeser
                            this.mapMarker.on('dragend', (e) => {
                                this.calculateFee(map, e.target.getLatLng());
                            });
                            
                            // Hitung jarak awal
                            this.calculateFee(map, this.mapMarker.getLatLng());
                            this.mapInitialized = true;
                        }
                        
                        // Penting: Memaksa peta menyesuaikan ukuran layarnya setelah pop-up muncul
                        window.dispatchEvent(new Event('resize'));
                    }, 300);
                },
                
                calculateFee(mapInstance, customerLatLng) {
                    const shopLatLng = L.latLng(this.shopLat, this.shopLng);
                    
                    // Hitung jarak dalam meter bawaan Leaflet
                    const meters = mapInstance.distance(shopLatLng, customerLatLng);
                    this.distanceKm = (meters / 1000).toFixed(1); // Bulatkan ke 1 desimal
                    
                    // Logika Tarif Ongkir (3km pertama gratis, selanjutnya Rp 2000 per KM)
                    if (this.distanceKm > 3) {
                        const extraKm = Math.ceil(this.distanceKm - 3); // Dibulatkan ke atas
                        this.ongkir = extraKm * 2000;
                    } else {
                        this.ongkir = 0;
                    }
                }
            }
        }
    </script>
</x-customer-layout>