<x-customer-layout>
    <!-- State Management Alpine.js untuk Keranjang -->
    <!-- State Management Alpine.js untuk Keranjang + BACKGROUND PATTERN ANIMASI -->
    <div x-data="cartSystem()" class="bg-[#990F14] min-h-screen pb-32" style="background-image: url('{{ asset('pattern.png') }}'); background-repeat: repeat; background-size: 200px;">
        
        <!-- Header & Logo -->
        <div class="pt-10 pb-6 px-6 text-center">
            <!-- Tempat Logo Transparan (Tanpa Border Lingkaran, Ukuran Diperbesar) -->
            <div class="w-40 mx-auto mb-3 flex justify-center">
                <!-- Gunakan nama file logo-geprek.png milik Anda -->
                <img src="{{ asset('geprek-logo.png') }}" class="w-full h-auto object-contain drop-shadow-xl" alt="Logo Ayam Geprek">
            </div>
            
            <!-- Font Lilita One -->
            <h1 class="text-white font-lilita text-3xl leading-tight tracking-wide drop-shadow-md">Pilih Menu,<br>Kami Siap Antar..</h1>
        </div>

        <!-- Daftar Kategori & Menu -->
        <div class="px-6 space-y-8">
            @foreach($categories as $category)
                @php
                    $menusInCategory = $menus->where('category_id', $category->id);
                @endphp
                
                @if($menusInCategory->count() > 0)
                    <div>
                        <h2 class="text-white font-bold text-xl mb-4">{{ $category->name }}</h2>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($menusInCategory as $menu)
                                <div class="bg-white rounded-2xl p-3 shadow-md flex flex-col justify-between">
                                    <div>
                                        <div class="aspect-square rounded-xl overflow-hidden mb-3 bg-gray-100">
                                            @if($menu->image_url)
                                                <img src="{{ asset('storage/' . $menu->image_url) }}" class="w-full h-full object-cover" alt="{{ $menu->name }}">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Pic</div>
                                            @endif
                                        </div>
                                        <h3 class="font-bold text-gray-900 text-sm leading-tight mb-1">{{ $menu->name }}</h3>
                                    </div>
                                    <div class="flex justify-between items-end mt-2">
                                        <p class="font-extrabold text-[#b01116] text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                        <!-- Tombol Buka Pop-up Menu -->
                                        <button @click="openMenuModal({{ $menu }})" class="bg-[#b01116] text-white p-1.5 rounded-full shadow hover:bg-red-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- ========================================== -->
        <!-- BOTTOM SHEET (MODAL PILIHAN MENU)          -->
        <!-- ========================================== -->
        <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-end justify-center sm:max-w-md sm:mx-auto" style="display: none;" x-cloak>
            <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50" @click="isModalOpen = false"></div>
            
            <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="bg-white w-full rounded-t-3xl z-10 p-6 pb-8 shadow-2xl max-h-[85vh] overflow-y-auto">
                
                <h3 class="text-xl font-black text-gray-900 mb-4" x-text="selectedMenu ? selectedMenu.name : ''"></h3>
                
                <template x-if="selectedMenu && selectedMenu.available_parts">
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 font-medium mb-2">Pilih bagian ayam</p>
                        <div class="space-y-2">
                            <template x-for="part in JSON.parse(selectedMenu.available_parts)" :key="part">
                                <label class="flex items-center">
                                    <input type="radio" name="bagian_ayam" :value="part" x-model="selectedOptions.bagian" class="w-5 h-5 text-[#b01116] focus:ring-[#b01116] border-gray-300">
                                    <span class="ml-3 text-sm text-gray-700 font-medium" x-text="part"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="selectedMenu && selectedMenu.price_without_rice">
                    <div class="mb-6">
                        <p class="text-sm text-gray-500 font-medium mb-2">Pilih paket</p>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="paket_nasi" value="Paket Nasi" x-model="selectedOptions.nasi" class="w-5 h-5 text-[#b01116] focus:ring-[#b01116] border-gray-300">
                                <span class="ml-3 text-sm text-gray-700 font-medium">Paket Nasi</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="paket_nasi" value="Tanpa Nasi" x-model="selectedOptions.nasi" class="w-5 h-5 text-[#b01116] focus:ring-[#b01116] border-gray-300">
                                <span class="ml-3 text-sm text-gray-700 font-medium">Tanpa Nasi</span>
                            </label>
                        </div>
                    </div>
                </template>

                <div class="flex items-center mb-6">
                    <span class="text-sm text-gray-500 font-medium mr-2">Total Harga:</span>
                    <span class="text-[#b01116] font-bold" x-text="'Rp ' + calculatePrice().toLocaleString('id-ID')"></span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button @click="isModalOpen = false" class="py-3 px-4 rounded-full border-2 border-[#b01116] text-[#b01116] font-bold text-sm text-center">Kembali</button>
                    <button @click="addToCart()" class="py-3 px-4 rounded-full bg-[#b01116] text-white font-bold text-sm text-center shadow-lg">Pesan</button>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- FLOATING BAR (KERANJANG)                   -->
        <!-- ========================================== -->
        <div x-show="cart.length > 0" x-transition.translate class="fixed bottom-0 left-0 right-0 p-4 z-40 flex justify-center sm:max-w-md sm:mx-auto" style="display: none;" x-cloak>
            <div class="bg-white rounded-full shadow-[0_-4px_20px_rgba(0,0,0,0.15)] w-full p-2 flex items-center justify-between border-2 border-[#b01116]">
                <div class="flex items-center pl-4">
                    <svg class="w-8 h-8 text-[#b01116] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <div>
                        <p class="text-xs font-bold text-gray-900 leading-tight" x-text="cartTotalItems() + ' Item'"></p>
                        <p class="text-base font-black text-yellow-500 leading-tight" x-text="'Rp ' + cartTotalPrice().toLocaleString('id-ID')"></p>
                    </div>
                </div>
                
                <!-- Form tersembunyi untuk membawa data keranjang ke halaman checkout -->
                <form action="{{ route('frontend.checkout') }}" method="POST" class="m-0">
                    @csrf
                    <input type="hidden" name="cart_data" :value="JSON.stringify(cart)">
                    <button type="submit" class="bg-[#b01116] text-white rounded-full py-2.5 px-6 font-bold text-sm flex items-center shadow-md">
                        Lihat Pesanan
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Script Alpine JS Khusus Logic E-Menu -->
    <script>
        function cartSystem() {
            return {
                cart: [],
                isModalOpen: false,
                selectedMenu: null,
                selectedOptions: { bagian: null, nasi: 'Paket Nasi' },
                
                openMenuModal(menu) {
                    this.selectedMenu = menu;
                    this.selectedOptions = { bagian: null, nasi: 'Paket Nasi' };
                    // Default seleksi pertama jika ada
                    if (menu.available_parts) {
                        let parts = JSON.parse(menu.available_parts);
                        if(parts.length > 0) this.selectedOptions.bagian = parts[0];
                    }
                    this.isModalOpen = true;
                },
                
                calculatePrice() {
                    if (!this.selectedMenu) return 0;
                    if (this.selectedOptions.nasi === 'Tanpa Nasi' && this.selectedMenu.price_without_rice) {
                        return parseInt(this.selectedMenu.price_without_rice);
                    }
                    return parseInt(this.selectedMenu.price);
                },

                addToCart() {
                    const price = this.calculatePrice();
                    this.cart.push({
                        menu_id: this.selectedMenu.id,
                        name: this.selectedMenu.name,
                        image: this.selectedMenu.image_url,
                        price: price,
                        qty: 1,
                        subtotal: price,
                        bagian: this.selectedOptions.bagian,
                        nasi: (this.selectedMenu.price_without_rice) ? this.selectedOptions.nasi : null
                    });
                    this.isModalOpen = false;
                },

                cartTotalItems() { return this.cart.length; },
                cartTotalPrice() { return this.cart.reduce((total, item) => total + item.subtotal, 0); }
            }
        }
    </script>
</x-customer-layout>