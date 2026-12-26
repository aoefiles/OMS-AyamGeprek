<x-customer-layout>
    <div class="bg-gray-100 min-h-screen">
        
        <!-- Header -->
        <div class="bg-[#8B0000] px-4 py-4 flex items-center shadow-md">
            <div class="text-white mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
            </div>
            <!-- Font Lilita One -->
            <h1 class="text-white font-lilita tracking-wide text-2xl mx-auto pr-10 pt-1">Verifikasi Pembayaran</h1>
        </div>

        <div class="p-6">
            @if($order->payment_method == 'qris')
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-center font-bold text-gray-900 text-lg mb-4">Pembayaran Midtrans Qris</h2>
                    
                    <!-- Dummy QRIS Box -->
                    <div class="aspect-square bg-gray-200 rounded-xl flex items-center justify-center mb-6 w-3/4 mx-auto">
                        <span class="font-black text-gray-500 tracking-wider">QRIS CODE</span>
                    </div>

                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-start">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <ol class="text-[10px] text-gray-600 space-y-1 list-decimal pl-3">
                            <li>Scan QR atau Screenshot gambar di atas</li>
                            <li>Bayar menggunakan m-banking/e-wallet</li>
                            <li>Setelah diverifikasi Midtrans update pesanan akan dikirim via Whatsapp</li>
                        </ol>
                    </div>
                </div>

                @if($order->payment_status == 'paid')
                    <!-- Kondisi SUKSES BAYAR (Gambar 5) -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6 flex flex-col items-center justify-center text-green-500">
                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h2 class="font-bold text-lg">Pembayaran Berhasil</h2>
                    </div>
                    
                    <!-- Ubah SEMUA tag tombol Kembali ke WhatsApp menjadi seperti ini -->
                    <a href="https://wa.me/628000000" class="flex items-center justify-center w-full bg-[#00c853] text-white rounded-full py-4 text-center font-bold shadow-md hover:bg-green-600 transition">
                        <!-- Ikon WhatsApp -->
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Kembali ke WhatsApp
                    </a>
                @else
                    <!-- Kondisi MENUNGGU PEMBAYARAN (Gambar 4) -->
                    <!-- KITA JADIKAN TOMBOL INI SEBAGAI PEMICU SIMULASI API MIDTRANS -->
                    <form action="{{ route('frontend.mockSuccess', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6 flex flex-col items-center justify-center text-gray-400 hover:bg-gray-50 transition cursor-pointer" title="Klik untuk simulasi sukses bayar">
                            <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h2 class="font-bold text-base">Menunggu proses pembayaran...</h2>
                        </button>
                    </form>
                    
                    <a href="https://wa.me/628000000" class="block w-full bg-gray-400 text-white rounded-full py-4 text-center font-bold shadow-md">
                        Kembali ke WhatsApp
                    </a>
                @endif

            @else
                <!-- Jika memilih COD -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-6 flex flex-col items-center text-center">
                    <svg class="w-16 h-16 text-yellow-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <h2 class="font-black text-gray-900 text-xl mb-2">Pesanan Diproses!</h2>
                    <p class="text-sm text-gray-500">Siapkan uang tunai sesuai total pesanan Anda saat makanan tiba.</p>
                </div>
                <a href="https://wa.me/628000000" class="block w-full bg-[#00c853] text-white rounded-full py-4 text-center font-bold shadow-md">Kembali ke WhatsApp</a>
            @endif
        </div>
    </div>
</x-customer-layout>