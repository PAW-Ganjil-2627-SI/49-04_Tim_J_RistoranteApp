<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $menus = Schema::hasTable('menus')
            ? Menu::orderBy('kategori')->orderBy('nama')->get()
            : collect();

        $mejas = Schema::hasTable('mejas')
            ? Meja::orderBy('nomor_meja')->get()
            : collect();

        $mejaTersedia = $mejas->where('status', 'Tersedia')->count();
        $kategoriRingkas = $menus->groupBy('kategori')->map->count();

        return view('dashboard', compact('menus', 'mejas', 'mejaTersedia', 'kategoriRingkas'));
    }
}
