<x-app-layout>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Riwayat Data Transaksi</h2>
        
        <div class="flex space-x-3">
            <!-- Tombol Advanced Filter -->
            <button class="flex items-center px-4 py-2 border border-[#b01116] text-[#b01116] bg-red-50 hover:bg-red-100 font-bold rounded shadow-sm text-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Advanced Filter
            </button>
            
            <!-- Tombol Export Excel -->
            <button class="flex items-center px-4 py-2 bg-[#b01116] hover:bg-red-800 text-white font-bold rounded shadow-sm text-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export Excel
            </button>
        </div>
    </div>

    <!-- Tabel Data Transaksi -->
    <div class="bg-white border border-gray-300 shadow-sm rounded-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left text-gray-600 whitespace-nowrap">
                <thead class="text-[10px] text-gray-500 bg-gray-200 uppercase border-b border-gray-300 font-extrabold">
                    <tr>
                        <th class="px-4 py-4">Order ID</th>
                        <th class="px-4 py-4">Tanggal</th>
                        <th class="px-4 py-4">Waktu</th>
                        <th class="px-4 py-4">Nama</th>
                        <th class="px-4 py-4">WhatsApp</th>
                        <th class="px-4 py-4">Alamat</th>
                        <th class="px-4 py-4">Lokasi</th>
                        <th class="px-4 py-4">Kategori</th>
                        <th class="px-4 py-4">Menu</th>
                        <th class="px-4 py-4">Bagian</th>
                        <th class="px-4 py-4">Nasi</th>
                        <th class="px-4 py-4">Pembayaran</th>
                        <th class="px-4 py-4">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($transactions as $detail)
                        @php
                            $order = $detail->order;
                            $opts = $detail->custom_options ? json_decode($detail->custom_options, true) : null;
                            $lokasi = ($order->latitude && $order->longitude) ? 'Maps' : '-';
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 font-bold text-gray-900">#{{ explode('-', $order->order_number)[2] ?? $order->order_number }}</td>
                            <td class="px-4 py-4">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-4">{{ $order->created_at->format('H:i') }}</td>
                            <td class="px-4 py-4">{{ Str::limit($order->customer_name ?? 'Guest', 15) }}</td>
                            <td class="px-4 py-4">{{ $order->wa_number }}</td>
                            <td class="px-4 py-4 truncate max-w-[150px]" title="{{ $order->address_detail }}">{{ $order->address_detail ?? '-' }}</td>
                            <td class="px-4 py-4">{{ $lokasi }}</td>
                            <td class="px-4 py-4">{{ $detail->menu->category->name ?? '-' }}</td>
                            <td class="px-4 py-4 font-semibold text-gray-800">{{ $detail->menu->name }}</td>
                            <td class="px-4 py-4">{{ $opts['bagian'] ?? '-' }}</td>
                            <td class="px-4 py-4">{{ $opts['nasi'] ?? '-' }}</td>
                            <td class="px-4 py-4 uppercase font-bold {{ $order->payment_method == 'qris' ? 'text-blue-600' : 'text-orange-600' }}">{{ $order->payment_method }}</td>
                            <td class="px-4 py-4 font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="px-4 py-8 text-center text-gray-500">
                                Belum ada riwayat transaksi yang selesai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
</x-app-layout>