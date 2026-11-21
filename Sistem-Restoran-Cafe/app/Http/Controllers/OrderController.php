<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private const KATEGORI = ['ALL', 'Dessert', 'Main Course', 'Drink'];

    public function index()
    {
        $menus = Menu::all();
        $kategoriList = self::KATEGORI;
        $dipilih = [];
        $ringkasan = [];
        $total = 0;

        return view('menu.index', compact('menus', 'kategoriList', 'dipilih', 'ringkasan', 'total'));
    }

    public function order(Request $request)
    {
        $request->validate([
            'menu' => 'required|array|min:1',
        ], [
            'menu.required' => 'Pilih minimal satu menu terlebih dahulu',
        ]);

        $dipilih = array_map('intval', $request->input('menu', []));
        $menus = Menu::all();
        $ringkasan = Menu::whereIn('id', $dipilih)->get();
        $total = $ringkasan->sum('harga');
        $kategoriList = self::KATEGORI;

        return view('menu.index', compact('menus', 'kategoriList', 'dipilih', 'ringkasan', 'total'));
    }
}