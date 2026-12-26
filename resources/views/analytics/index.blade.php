<x-app-layout>
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Analisis Penjualan</h2>
        <p class="text-gray-500 text-sm mt-1">Ringkasan performa bisnis Anda secara real-time.</p>
    </div>

    <!-- Top Cards (Statistik Utama) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Total Pendapatan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center">
            <div class="p-4 rounded-full bg-green-100 text-green-600 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase">Pendapatan Bersih</p>
                <p class="text-2xl font-black text-gray-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Card 2: Pesanan Selesai -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center">
            <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase">Pesanan Selesai</p>
                <p class="text-2xl font-black text-gray-900">{{ $totalPesananSelesai }} <span class="text-sm font-normal text-gray-500">transaksi</span></p>
            </div>
        </div>

        <!-- Card 3 & 4: Metode Pembayaran -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 col-span-1 md:col-span-2 flex justify-around items-center">
            <div class="text-center">
                <p class="text-sm font-medium text-gray-500 uppercase mb-1">Transaksi QRIS</p>
                <p class="text-3xl font-black text-[#b01116]">{{ $qrisCount }}</p>
            </div>
            <div class="h-12 border-l-2 border-gray-200"></div>
            <div class="text-center">
                <p class="text-sm font-medium text-gray-500 uppercase mb-1">Transaksi COD</p>
                <p class="text-3xl font-black text-orange-500">{{ $codCount }}</p>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah: Menu Terlaris -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                Top 5 Menu Terlaris
            </h3>
            
            <div class="space-y-4">
                @forelse ($produkTerlaris as $index => $item)
                    <div class="flex items-center justify-between p-3 {{ $index == 0 ? 'bg-red-50 border border-red-100 rounded-lg' : 'border-b border-gray-100' }}">
                        <div class="flex items-center">
                            <span class="text-lg font-bold text-gray-400 mr-4">#{{ $index + 1 }}</span>
                            @if($item->menu->image_url)
                                <img src="{{ asset('storage/' . $item->menu->image_url) }}" alt="menu" class="w-10 h-10 rounded object-cover mr-3 shadow-sm">
                            @else
                                <div class="w-10 h-10 rounded bg-gray-200 mr-3 flex items-center justify-center text-xs text-gray-400">No Pic</div>
                            @endif
                            <div>
                                <p class="font-bold text-gray-900">{{ $item->menu->name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->menu->category->name ?? 'Kategori' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-black text-[#b01116]">{{ $item->total_terjual }}</p>
                            <p class="text-xs text-gray-500">Terjual</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-6 italic">
                        Belum ada data penjualan.
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- Placeholder untuk Chart / Analisis tambahan di masa depan -->
        <div class="bg-gray-50 rounded-xl border border-dashed border-gray-300 p-6 flex flex-col items-center justify-center text-gray-400 min-h-[300px]">
            <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
            <p class="font-medium text-sm">Area untuk Integrasi Chart.js (Grafik Penjualan Bulanan)</p>
            <p class="text-xs mt-1 text-center max-w-xs">Bisa ditambahkan jika diperlukan visualisasi garis/batang di kemudian hari.</p>
        </div>
    </div>
</x-app-layout>