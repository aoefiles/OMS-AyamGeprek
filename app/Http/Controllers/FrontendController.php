<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Category;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    // 1. Halaman Katalog Utama
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        // Mengambil menu yang aktif saja
        $menus = Menu::with('category')->where('is_available', true)->get();
        return view('frontend.index', compact('categories', 'menus'));
    }

    // 2. Halaman Rincian Pesanan (Checkout)
    public function checkout(Request $request)
    {
        $cartData = json_decode($request->cart_data, true);
        if (!$cartData || count($cartData) == 0) {
            return redirect('/');
        }
        return view('frontend.checkout', compact('cartData'));
    }

    // 3. Proses Pesanan Masuk ke Database
   // 3. Proses Pesanan Masuk ke Database
    public function processOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'address_detail' => 'required|string',
            'payment_method' => 'required|in:qris,cod',
            'cart_data' => 'required'
        ]);

        $cartData = json_decode($request->cart_data, true);
        
        // HITUNG TOTAL BELANJA + ONGKIR
        $subtotal = collect($cartData)->sum('subtotal');
        $deliveryFee = $request->delivery_fee ?? 0;
        $totalPrice = $subtotal + $deliveryFee;

        // Buat Pesanan Induk
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(6)),
            'customer_name' => $request->customer_name,
            'wa_number' => '628000000000', // Mockup nomor pembeli
            'address_detail' => $request->address_detail,
            'total_price' => $totalPrice, // <--- Total kini sudah termasuk ongkir
            'payment_method' => $request->payment_method,
            'payment_status' => 'unpaid',
            'order_status' => 'pending',
            'order_notes' => $request->order_notes,
        ]);

        // Simpan Detail Menu yang dipesan
        foreach ($cartData as $item) {
            OrderDetail::create([
                'order_id' => $order->id,
                'menu_id' => $item['menu_id'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'custom_options' => json_encode([
                    'bagian' => $item['bagian'] ?? null,
                    'nasi' => $item['nasi'] ?? null
                ])
            ]);
        }

        return redirect()->route('frontend.payment', $order->id);
    }

    // 4. Halaman Verifikasi Pembayaran
    public function payment(Order $order)
    {
        return view('frontend.payment', compact('order'));
    }

    // 5. Endpoint Simulasi Sukses Bayar QRIS
    public function mockSuccess(Order $order)
    {
        $order->update(['payment_status' => 'paid']);
        return redirect()->back();
    }
}