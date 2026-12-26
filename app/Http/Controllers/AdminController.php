<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $status = $request->query('status', 'semua');
        
        $query = Order::with('orderDetails.menu')->orderBy('created_at', 'desc');

        // Logika Filter Tab
        if ($status == 'belum-bayar') {
            $query->where('order_status', 'pending');
        } elseif ($status == 'dimasak') {
            $query->where('order_status', 'processing');
        } elseif ($status == 'dikirim') {
            $query->where('order_status', 'shipping');
        } elseif ($status == 'selesai') {
            $query->where('order_status', 'completed');
        }

        $orders = $query->get();

        return view('dashboard', compact('orders', 'status'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processing,shipping,completed',
        ]);

        $order->order_status = $request->order_status;

        // Logika Otomatisasi COD: Jika pesanan Selesai (diterima), maka uang COD pasti sudah diserahkan
        if ($order->payment_method == 'cod' && $request->order_status == 'completed') {
            $order->payment_status = 'paid';
        }

        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}