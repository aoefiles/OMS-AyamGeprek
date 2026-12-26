<x-app-layout>
    <!-- 
      GLOBAL ALPINE STATE: 
      Mengatur Pop-up Tambah/Edit Kategori DAN Pop-up Hapus (Menu & Kategori) 
    -->
    <div x-data="{ 
            showCatModal: false, isEdit: false, catId: '', catName: '', catActive: true, formAction: '',
            showDeleteModal: false, deleteUrl: '', deleteMessage: '' 
         }">
        
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900">Manajemen Menu & Kategori</h2>
        </div>

        <!-- SISTEM TAB NAVIGASI -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="-mb-px flex space-x-8">
                <a href="{{ route('menus.index', ['tab' => 'menu']) }}" class="whitespace-nowrap pb-4 px-1 border-b-2 font-bold text-sm transition {{ $tab === 'menu' ? 'border-[#b01116] text-[#b01116]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Daftar Menu
                </a>
                <a href="{{ route('menus.index', ['tab' => 'kategori']) }}" class="whitespace-nowrap pb-4 px-1 border-b-2 font-bold text-sm transition {{ $tab === 'kategori' ? 'border-[#b01116] text-[#b01116]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Kategori
                </a>
            </nav>
        </div>

        <!-- ========================================== -->
        <!-- KONTEN TAB: DAFTAR MENU                    -->
        <!-- ========================================== -->
        @if($tab === 'menu')
            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Menu Ditambahkan</h3>
                
                <div class="flex justify-between items-center mb-4">
                    <div class="flex space-x-3 overflow-x-auto pb-2">
                        <a href="{{ route('menus.index', ['tab' => 'menu', 'filter' => 'semua']) }}" class="px-5 py-1.5 rounded-full text-sm font-semibold border transition {{ $filter == 'semua' ? 'bg-[#b01116] text-white border-[#b01116]' : 'bg-white text-gray-500 border-gray-300 hover:bg-gray-50' }}">Semua</a>
                        @foreach($activeCategories as $cat)
                            <a href="{{ route('menus.index', ['tab' => 'menu', 'filter' => $cat->id]) }}" class="px-5 py-1.5 rounded-full text-sm font-semibold border transition {{ $filter == $cat->id ? 'bg-[#b01116] text-white border-[#b01116]' : 'bg-white text-gray-500 border-gray-300 hover:bg-gray-50' }}">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                    <a href="{{ route('menus.create') }}" class="flex items-center bg-[#b01116] hover:bg-red-800 text-white font-bold py-2 px-5 rounded shadow-sm text-sm transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        TAMBAH MENU BARU
                    </a>
                </div>

                <div class="bg-white border border-gray-300 rounded-sm overflow-hidden shadow-sm mt-2">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-500 bg-gray-200 uppercase font-extrabold border-b border-gray-300">
                            <tr>
                                <th class="px-6 py-4 text-center w-16"></th>
                                <th class="px-6 py-4">Nama Menu</th>
                                <th class="px-6 py-4 text-center">Kategori</th>
                                <th class="px-6 py-4 text-center">Harga</th>
                                <th class="px-6 py-4 text-center">Stok</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($menus as $menu)
                                <tr class="hover:bg-gray-50 items-center">
                                    <td class="px-6 py-3 text-center">
                                        @if($menu->image_url)
                                            <!-- Kontainer fixed-size untuk mencegah gambar terhimpit tabel -->
                                            <div class="w-16 h-16 mx-auto overflow-hidden rounded-md border border-gray-200 shadow-sm flex-shrink-0">
                                                <img src="{{ asset('storage/' . $menu->image_url) }}" class="w-full h-full object-cover" alt="img">
                                            </div>
                                        @else
                                            <div class="w-16 h-16 rounded-md bg-gray-100 mx-auto flex items-center justify-center text-[10px] text-gray-400 shadow-sm flex-shrink-0 border border-gray-200">No Pic</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 font-bold text-gray-900">{{ $menu->name }}</td>
                                    <td class="px-6 py-3 text-center">
                                        @php
                                            $badgeColor = Str::contains(strtolower($menu->category->name ?? ''), 'ayam') ? 'bg-orange-400' : 'bg-blue-400';
                                        @endphp
                                        <span class="px-4 py-1.5 rounded-full text-xs font-bold text-white {{ $badgeColor }}">{{ $menu->category->name ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-center font-bold text-[#b01116]">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3 text-center">
                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="checkbox" class="sr-only peer" {{ $menu->is_available ? 'checked' : '' }} disabled>
                                            <div class="relative w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#b01116]"></div>
                                        </label>
                                    </td>
                                    <td class="px-6 py-3 text-center flex justify-center items-center space-x-3 mt-3">
                                        <!-- Tombol Edit Menu -->
                                        <a href="{{ route('menus.edit', $menu->id) }}" class="text-gray-500 hover:text-[#b01116]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <!-- Tombol Hapus Menu (Memicu Modal) -->
                                        <button type="button" @click="showDeleteModal = true; deleteUrl = '{{ route('menus.destroy', $menu->id) }}'; deleteMessage = 'Yakin ingin menghapus menu \'{{ $menu->name }}\'?'" class="text-red-600 hover:text-red-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Katalog menu kosong.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $menus->appends(['tab' => 'menu', 'filter' => $filter])->links() }}</div>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- KONTEN TAB: DAFTAR KATEGORI                -->
        <!-- ========================================== -->
        @if($tab === 'kategori')
            <div class="mb-4">
                <div class="flex justify-between items-center mb-4 mt-2">
                    <h3 class="text-lg font-bold text-gray-900">Daftar Kategori</h3>
                    <!-- Tombol Tambah Kategori -->
                    <button @click="showCatModal = true; isEdit = false; catName = ''; catActive = true; formAction = '{{ route('categories.store') }}'" class="flex items-center bg-[#b01116] hover:bg-red-800 text-white font-bold py-2 px-5 rounded shadow-sm text-sm transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        TAMBAH KATEGORI BARU
                    </button>
                </div>

                <div class="bg-white border border-gray-300 rounded-sm overflow-hidden shadow-sm">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-500 bg-gray-200 uppercase font-extrabold border-b border-gray-300">
                            <tr>
                                <th class="px-10 py-4 w-1/3">Nama Kategori</th>
                                <th class="px-6 py-4 text-center w-1/3">Status</th>
                                <th class="px-6 py-4 text-center w-1/3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($categories as $kategori)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-10 py-5 font-bold text-gray-900 text-base">{{ $kategori->name }}</td>
                                    <td class="px-6 py-5 text-center">
                                        @if($kategori->is_active)
                                            <span class="px-6 py-1.5 rounded-full text-xs font-bold border border-green-500 text-green-600 uppercase tracking-widest">Active</span>
                                        @else
                                            <span class="px-6 py-1.5 rounded-full text-xs font-bold border border-gray-300 text-gray-400 uppercase tracking-widest">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-center flex justify-center items-center space-x-4">
                                        <!-- Tombol Edit Kategori -->
                                        <button @click="showCatModal = true; isEdit = true; catId = '{{ $kategori->id }}'; catName = '{{ $kategori->name }}'; catActive = {{ $kategori->is_active ? 'true' : 'false' }}; formAction = '/categories/{{ $kategori->id }}'" class="text-gray-500 hover:text-[#b01116]">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        <!-- Tombol Hapus Kategori (Memicu Modal) -->
                                        <button type="button" @click="showDeleteModal = true; deleteUrl = '{{ route('categories.destroy', $kategori->id) }}'; deleteMessage = 'Yakin ingin menghapus kategori \'{{ $kategori->name }}\'? PERINGATAN: Semua menu di dalamnya akan ikut terhapus!'" class="text-[#b01116] hover:text-red-800">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">Belum ada kategori yang dibuat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $categories->appends(['tab' => 'kategori'])->links() }}</div>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- POP-UP MODAL: TAMBAH / EDIT KATEGORI       -->
        <!-- ========================================== -->
        <div x-show="showCatModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showCatModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true"><div class="absolute inset-0 bg-gray-500 opacity-75"></div></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showCatModal" x-transition.scale class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form :action="formAction" method="POST">
                        @csrf
                        <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4" x-text="isEdit ? 'Edit Kategori' : 'Tambah Kategori Baru'"></h3>
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
                                <input type="text" name="name" x-model="catName" class="w-full border-gray-300 rounded-md focus:ring-[#b01116] focus:border-[#b01116]" required>
                            </div>
                            <div class="mb-2">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" x-model="catActive" class="rounded border-gray-300 text-[#b01116] focus:ring-[#b01116]">
                                    <span class="ml-2 text-sm text-gray-700 font-medium">Kategori Aktif (Ditampilkan ke pembeli)</span>
                                </label>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#b01116] text-base font-medium text-white hover:bg-red-800 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                            <button type="button" @click="showCatModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- POP-UP MODAL: KONFIRMASI HAPUS DATA        -->
        <!-- ========================================== -->
        <div x-show="showDeleteModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showDeleteModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true"><div class="absolute inset-0 bg-gray-500 opacity-75"></div></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showDeleteModal" x-transition.scale class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 flex items-start">
                        <!-- Ikon Peringatan -->
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-bold text-gray-900">Konfirmasi Hapus</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500" x-text="deleteMessage"></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <form :action="deleteUrl" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">Hapus Data</button>
                        </form>
                        <button type="button" @click="showDeleteModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- Penutup Global x-data -->
</x-app-layout>