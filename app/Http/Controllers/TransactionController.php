<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Mengambil data detail pesanan beserta relasi pesanan utama, menu, dan kategorinya
        // Hanya mengambil pesanan yang sudah berstatus 'completed' (Selesai)
        $transactions = OrderDetail::with(['order', 'menu.category'])
            ->whereHas('order', function($query) {
                $query->where('order_status', 'completed');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15); // Menampilkan 15 data per halaman sesuai desain Anda

        return view('transactions.index', compact('transactions'));
    }
}