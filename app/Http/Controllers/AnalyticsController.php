<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // 1. Total Pendapatan (Hanya pesanan yang sudah Lunas / Paid)
        $totalPendapatan = Order::where('payment_status', 'paid')->sum('total_price');

        // 2. Total Pesanan Selesai
        $totalPesananSelesai = Order::where('order_status', 'completed')->count();

        // 3. Perbandingan Metode Pembayaran (Semua status pesanan)
        $qrisCount = Order::where('payment_method', 'qris')->count();
        $codCount = Order::where('payment_method', 'cod')->count();

        // 4. Menu Terlaris (Berdasarkan jumlah Qty yang dibeli pada pesanan berstatus Selesai)
        $produkTerlaris = OrderDetail::select('menu_id', DB::raw('SUM(qty) as total_terjual'))
            ->whereHas('order', function($query) {
                $query->where('order_status', 'completed');
            })
            ->groupBy('menu_id')
            ->orderByDesc('total_terjual')
            ->take(5) // Ambil 5 teratas
            ->with('menu') // Load relasi nama menu
            ->get();

        return view('analytics.index', compact(
            'totalPendapatan', 
            'totalPesananSelesai', 
            'qrisCount', 
            'codCount', 
            'produkTerlaris'
        ));
    }
}