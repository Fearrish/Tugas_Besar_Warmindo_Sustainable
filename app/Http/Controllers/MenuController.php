<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();
        return response()->json($menus);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|integer|min:1',
            'stok_harian' => 'required|integer|min:1',
        ]);

        $menu = Menu::create([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'stok_harian' => $request->stok_harian,
            'sisa_porsi' => $request->stok_harian,
            'is_diskon_sustainable' => false,
        ]);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan.',
            'data' => $menu
        ], 201);
    }

    // Fitur Sustainable: diskon makanan sisa menjelang tutup agar mengurangi food waste
    public function aktifkanDiskonSustainable($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->is_diskon_sustainable) {
            return response()->json([
                'message' => 'Diskon sustainable untuk menu ini sudah aktif.',
                'data' => $menu
            ], 200);
        }

        $menu->is_diskon_sustainable = true;
        $menu->harga = (int) ($menu->harga * 0.5);
        $menu->save();

        return response()->json([
            'message' => 'Diskon sustainable berhasil diaktifkan. Harga menu dipotong 50% untuk mengurangi food waste.',
            'data' => $menu
        ]);
    }
}