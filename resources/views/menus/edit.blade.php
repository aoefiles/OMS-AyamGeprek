<x-app-layout>
    <div class="mb-6">
        <p class="text-sm text-gray-500 font-bold mb-2">Menu & Kategori <span class="text-[#b01116]">> Edit Menu</span></p>
        <div class="flex justify-between items-center">
            <h2 class="text-3xl font-bold text-gray-900">Edit Menu: {{ $menu->name }}</h2>
            <div class="flex space-x-4">
                <a href="{{ route('menus.index') }}" class="px-8 py-2 border border-[#b01116] text-[#b01116] rounded-full font-bold hover:bg-red-50 transition">Batal</a>
                <button type="submit" form="form-edit-menu" class="px-8 py-2 bg-[#b01116] text-white rounded-full font-bold hover:bg-red-800 transition">Simpan Perubahan</button>
            </div>
        </div>
    </div>

    @php
        $parts = $menu->available_parts ? json_decode($menu->available_parts, true) : [];
    @endphp

    <form id="form-edit-menu" action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data" 
          x-data="{ category: '{{ old('category_id', $menu->category_id) }}', mainDishId: '{{ $mainDishId }}', isMainDish: false }" 
          x-init="isMainDish = (category == mainDishId); $watch('category', value => isMainDish = (value == mainDishId))">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- KOLOM KIRI: FORM INPUT -->
            <div class="md:col-span-2 bg-white border border-gray-300 rounded-lg p-8 shadow-sm">
                <div class="mb-6">
                    <label class="block text-gray-900 font-bold mb-2">Nama Item<span class="text-[#b01116]">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $menu->name) }}" class="w-full border-gray-300 rounded-md focus:ring-[#b01116]" required>
                </div>

                <!-- TAMPILAN BUKAN MAIN DISH -->
                <div x-show="!isMainDish" x-cloak class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Kategori<span class="text-[#b01116]">*</span></label>
                            <select name="category_id" x-model="category" class="w-full border-gray-300 rounded-md">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $menu->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Harga<span class="text-[#b01116]">*</span></label>
                            <input type="number" name="price" value="{{ old('price', $menu->price) }}" class="w-full border-gray-300 rounded-md">
                        </div>
                    </div>
                    <div>
                        <label class="inline-flex items-center cursor-pointer mt-4">
                            <input type="checkbox" name="is_available" class="sr-only peer" {{ $menu->is_available ? 'checked' : '' }}>
                            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#b01116]"></div>
                            <span class="ml-3 text-sm font-bold text-gray-900">Stok Tersedia</span>
                        </label>
                    </div>
                </div>

                <!-- TAMPILAN MAIN DISH -->
                <div x-show="isMainDish" x-cloak class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Harga<span class="text-[#b01116]">*</span></label>
                            <input type="number" name="price_main" value="{{ old('price', $menu->price) }}" class="w-full border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-gray-900 font-bold mb-2">Harga tanpa nasi</label>
                            <input type="number" name="price_without_rice" value="{{ old('price_without_rice', $menu->price_without_rice) }}" class="w-full border-gray-300 rounded-md">
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-900 font-bold mb-3">Bagian Ayam yang tersedia<span class="text-[#b01116]">*</span></label>
                        <div class="flex space-x-6">
                            <label class="inline-flex items-center cursor-pointer"><input type="checkbox" name="available_parts[]" value="Dada" {{ in_array('Dada', $parts) ? 'checked' : '' }} class="w-4 h-4 text-[#b01116]"><span class="ml-2">Dada</span></label>
                            <label class="inline-flex items-center cursor-pointer"><input type="checkbox" name="available_parts[]" value="Paha bawah" {{ in_array('Paha bawah', $parts) ? 'checked' : '' }} class="w-4 h-4 text-[#b01116]"><span class="ml-2">Paha bawah</span></label>
                            <label class="inline-flex items-center cursor-pointer"><input type="checkbox" name="available_parts[]" value="Paha atas" {{ in_array('Paha atas', $parts) ? 'checked' : '' }} class="w-4 h-4 text-[#b01116]"><span class="ml-2">Paha atas</span></label>
                            <label class="inline-flex items-center cursor-pointer"><input type="checkbox" name="available_parts[]" value="Sayap" {{ in_array('Sayap', $parts) ? 'checked' : '' }} class="w-4 h-4 text-[#b01116]"><span class="ml-2">Sayap</span></label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: FOTO -->
            <div class="md:col-span-1 bg-white border border-gray-300 rounded-lg p-8 shadow-sm flex flex-col items-center">
                <label class="block text-gray-900 font-bold mb-6 text-center">Foto Produk</label>
                <div class="w-full aspect-square bg-gray-100 mb-4 flex items-center justify-center relative overflow-hidden group rounded-md border border-gray-200">
                    @if($menu->image_url)
                        <img src="{{ asset('storage/' . $menu->image_url) }}" alt="Preview" class="absolute inset-0 w-full h-full object-cover">
                    @endif
                    <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" title="Klik untuk ganti foto">
                    <div class="text-center bg-black bg-opacity-50 text-white w-full py-2 absolute bottom-0 opacity-0 group-hover:opacity-100 transition z-0">
                        <span class="text-sm font-bold">Ganti Foto</span>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-app-layout>