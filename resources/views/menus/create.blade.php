<x-app-layout>
    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data" 
          x-data="{ 
              category: '{{ old('category_id') }}', 
              mainDishId: '{{ $mainDishId }}',
              isMainDish: false,
              imageUrl: null,
              fileChosen(event) {
                  const file = event.target.files[0];
                  if (file) {
                      this.imageUrl = URL.createObjectURL(file);
                  }
              }
          }" 
          x-init="isMainDish = (category == mainDishId); $watch('category', value => isMainDish = (value == mainDishId))">
        @csrf

        <!-- Header & Tombol Aksi -->
        <div class="mb-6">
            <p class="text-sm text-gray-500 font-bold mb-2">Menu & Kategori <span class="text-[#b01116]">> Tambah Menu Baru</span></p>
            <div class="flex justify-between items-center">
                <h2 class="text-3xl font-bold text-gray-900">Tambah Menu Baru</h2>
                <div class="flex space-x-4">
                    <a href="{{ route('menus.index') }}" class="px-8 py-2 border border-[#b01116] text-[#b01116] rounded-full font-bold hover:bg-red-50 transition">Batal</a>
                    <button type="submit" class="px-8 py-2 bg-[#b01116] text-white rounded-full font-bold hover:bg-red-800 transition shadow-md">Simpan Menu</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- KOLOM KIRI: FORM INPUT -->
            <div class="md:col-span-2 bg-white border border-gray-300 rounded-xl p-8 shadow-sm">
                
                <div class="mb-6">
                    <label class="block text-gray-900 font-bold mb-2">Nama Item<span class="text-[#b01116]">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-md focus:ring-[#b01116] focus:border-[#b01116]" required placeholder="Cth: Ayam Geprek Spesial">
                </div>

                <!-- ========================================== -->
                <!-- TAMPILAN BUKAN MAIN DISH (MENU BIASA)      -->
                <!-- ========================================== -->
                <div x-show="!isMainDish" x-cloak class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Kategori<span class="text-[#b01116]">*</span></label>
                            <!-- Disable dropdown ini jika yang aktif adalah Main Dish agar tidak terkirim ke backend -->
                            <select name="category_id" x-model="category" x-bind:disabled="isMainDish" class="w-full border-gray-300 rounded-md focus:ring-[#b01116] focus:border-[#b01116]" required>
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Harga<span class="text-[#b01116]">*</span></label>
                            <input type="number" name="price" value="{{ old('price') }}" x-bind:disabled="isMainDish" class="w-full border-gray-300 rounded-md focus:ring-[#b01116] focus:border-[#b01116]" required>
                        </div>
                    </div>
                    <div>
                        <label class="inline-flex items-center cursor-pointer mt-2">
                            <input type="checkbox" name="is_available" value="1" checked x-bind:disabled="isMainDish" class="sr-only peer">
                            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#b01116]"></div>
                            <span class="ml-3 font-bold text-gray-700">Tersedia (Stok Harian Aktif)</span>
                        </label>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAMPILAN MAIN DISH (MENU AYAM KHUSUS)      -->
                <!-- ========================================== -->
                <div x-show="isMainDish" x-cloak class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Harga Lengkap<span class="text-[#b01116]">*</span></label>
                            <input type="number" name="price_main" value="{{ old('price') }}" x-bind:disabled="!isMainDish" class="w-full border-gray-300 rounded-md focus:ring-[#b01116] focus:border-[#b01116]" required>
                        </div>
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Harga Tanpa Nasi<span class="text-[#b01116]">*</span></label>
                            <!-- Tambahkan x-bind:required="isMainDish" agar wajib diisi saat mode Menu Ayam -->
                            <input type="number" name="price_without_rice" value="{{ old('price_without_rice') }}" x-bind:disabled="!isMainDish" x-bind:required="isMainDish" class="w-full border-gray-300 rounded-md focus:ring-[#b01116] focus:border-[#b01116]">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Kategori Tersimpan</label>
                            <input type="hidden" name="category_id" x-bind:value="mainDishId" x-bind:disabled="!isMainDish">
                            <input type="text" disabled value="Menu Ayam" class="w-full border-gray-300 rounded-md bg-gray-100 text-gray-500 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Status Stok</label>
                            <label class="inline-flex items-center cursor-pointer mt-2">
                                <input type="checkbox" name="is_available" value="1" checked x-bind:disabled="!isMainDish" class="sr-only peer">
                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#b01116]"></div>
                                <span class="ml-3 font-bold text-gray-700">Aktif</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-gray-100">
                        <label class="block text-gray-900 font-bold mb-3">Pilihan Bagian Ayam<span class="text-[#b01116]">*</span></label>
                        <div class="flex flex-wrap gap-4">
                            <label class="inline-flex items-center cursor-pointer p-3 border border-gray-200 rounded-lg hover:bg-red-50 transition">
                                <input type="checkbox" name="available_parts[]" value="Dada" x-bind:disabled="!isMainDish" class="w-5 h-5 rounded border-gray-300 text-[#b01116] focus:ring-[#b01116]">
                                <span class="ml-2 font-bold text-gray-700">Dada</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer p-3 border border-gray-200 rounded-lg hover:bg-red-50 transition">
                                <input type="checkbox" name="available_parts[]" value="Paha atas" x-bind:disabled="!isMainDish" class="w-5 h-5 rounded border-gray-300 text-[#b01116] focus:ring-[#b01116]">
                                <span class="ml-2 font-bold text-gray-700">Paha Atas</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer p-3 border border-gray-200 rounded-lg hover:bg-red-50 transition">
                                <input type="checkbox" name="available_parts[]" value="Paha bawah" x-bind:disabled="!isMainDish" class="w-5 h-5 rounded border-gray-300 text-[#b01116] focus:ring-[#b01116]">
                                <span class="ml-2 font-bold text-gray-700">Paha Bawah</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer p-3 border border-gray-200 rounded-lg hover:bg-red-50 transition">
                                <input type="checkbox" name="available_parts[]" value="Sayap" x-bind:disabled="!isMainDish" class="w-5 h-5 rounded border-gray-300 text-[#b01116] focus:ring-[#b01116]">
                                <span class="ml-2 font-bold text-gray-700">Sayap</span>
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: LIVE PREVIEW UPLOAD FOTO -->
            <div class="md:col-span-1 bg-white border border-gray-300 rounded-xl p-8 shadow-sm flex flex-col items-center">
                <label class="block text-gray-900 font-bold mb-4 text-center">Foto Produk<span class="text-[#b01116]">*</span></label>
                
                <div class="w-full aspect-square bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl mb-4 flex flex-col items-center justify-center relative overflow-hidden group hover:border-[#b01116] transition cursor-pointer">
                    
                    <!-- Input File (Transparan tapi bisa diklik 100% area kotak) -->
                    <input type="file" name="image" required @change="fileChosen" accept="image/png, image/jpeg, image/jpg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" title="Pilih Foto Produk">
                    
                    <!-- Jika Foto Belum Dipilih -->
                    <div x-show="!imageUrl" class="text-center text-gray-400 group-hover:text-[#b01116] transition z-10 p-4">
                        <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-sm font-bold">Klik / Seret foto ke sini</span>
                    </div>

                    <!-- Jika Foto Sudah Dipilih (Live Preview) -->
                    <img x-show="imageUrl" :src="imageUrl" class="absolute inset-0 w-full h-full object-cover z-10" style="display: none;" alt="Preview">
                    
                    <!-- Hover Effect Saat Foto Sudah Ada -->
                    <div x-show="imageUrl" class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition z-10">
                        <span class="text-white font-bold px-4 py-2 border-2 border-white rounded-lg">Ganti Foto</span>
                    </div>
                </div>
                
                <p class="text-xs text-gray-400 text-center">Format: JPG, PNG. Maksimal 2MB.</p>
            </div>
        </div>
    </form>
</x-app-layout>