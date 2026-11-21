<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::all();
        $editItem = null;

        if ($request->has('edit')) {
            $editItem = Menu::find($request->query('edit'));
        }

        return view('crud', compact('menus', 'editItem'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:Dessert,Main Course,Drink',
            'harga' => 'required|numeric|min:1',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'harga.min' => 'Harga harus lebih dari 0',
        ]);

        Menu::create($request->only(['nama', 'kategori', 'harga']));

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan');
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:Dessert,Main Course,Drink',
            'harga' => 'required|numeric|min:1',
        ]);

        $menu->update($request->only(['nama', 'kategori', 'harga']));

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus');
    }
}