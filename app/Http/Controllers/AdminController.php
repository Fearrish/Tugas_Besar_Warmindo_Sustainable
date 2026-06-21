<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Menu;

class AdminController extends Controller
{
    public function index()
    {
        $orders = Order::with([
            'customer',
            'orderItems.menu'
        ])->latest()->get();

        $menus = Menu::latest()->get();

        return view('admin', compact('orders', 'menus'));
    }

    public function updateStatusPembayaran(Request $request, $id)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:belum_bayar,sudah_bayar'
        ]);

        $order = Order::findOrFail($id);
        $order->status_pembayaran = $request->status_pembayaran;
        $order->save();

        return redirect('/admin')->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function report()
    {
        $orders = Order::with([
            'customer',
            'orderItems.menu'
        ])->latest()->get();

        return view('report', compact('orders'));
    }
}