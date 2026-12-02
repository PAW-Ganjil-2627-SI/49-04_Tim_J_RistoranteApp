<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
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

        $orders = Schema::hasTable('orders')
            ? Order::with(['meja', 'items.menu'])
                ->where('user_id', Auth::id())
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $mejaTersedia = $mejas->where('status', 'Tersedia')->count();
        $kategoriRingkas = $menus->groupBy('kategori')->map->count();

        return view('dashboard', compact('menus', 'mejas', 'orders', 'mejaTersedia', 'kategoriRingkas'));
    }
}
