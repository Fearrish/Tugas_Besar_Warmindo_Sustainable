<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'orderItems.menu'])->latest()->get();

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'nomor_antrian' => 'required|string',
            'tipe_pesanan' => 'required|in:makan_di_sini,bawa_wadah_sendiri,bungkus_plastik',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah_porsi' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'nomor_antrian' => $request->nomor_antrian,
                'tipe_pesanan' => $request->tipe_pesanan,
                'total_harga' => 0,
                'status_pembayaran' => 'belum_bayar',
            ]);

            $totalHargaNota = 0;

            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                // Cek stok / sisa porsi
                if ($menu->sisa_porsi < $item['jumlah_porsi']) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Pesanan gagal. Stok menu "' . $menu->nama_menu . '" tidak mencukupi.'
                    ], 422);
                }

                $subtotal = $menu->harga * $item['jumlah_porsi'];
                $totalHargaNota += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'jumlah_porsi' => $item['jumlah_porsi'],
                    'subtotal' => $subtotal,
                ]);

                // Kurangi sisa porsi agar stok terpantau real-time
                $menu->sisa_porsi -= $item['jumlah_porsi'];
                $menu->save();
            }

            $order->total_harga = $totalHargaNota;
            $order->save();

            DB::commit();

            $pesanEco = 'Pesanan sukses dibuat.';
            if ($order->tipe_pesanan === 'bawa_wadah_sendiri') {
                $pesanEco = 'Pesanan sukses dibuat! Terima kasih telah membawa wadah sendiri dan mendukung pengurangan sampah plastik. 🍃';
            } elseif ($order->tipe_pesanan === 'makan_di_sini') {
                $pesanEco = 'Pesanan sukses dibuat! Terima kasih telah memilih makan di tempat dan membantu mengurangi sampah kemasan. 🌱';
            }

            return response()->json([
                'message' => $pesanEco,
                'data' => $order->load('customer', 'orderItems.menu')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi kesalahan saat membuat pesanan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}