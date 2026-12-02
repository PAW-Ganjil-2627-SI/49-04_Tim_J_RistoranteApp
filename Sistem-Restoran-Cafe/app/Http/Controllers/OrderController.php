<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const KATEGORI = ['ALL', 'Dessert', 'Main Course', 'Drink'];

    public function index(Request $request)
    {
        $menus = Schema::hasTable('menus')
            ? Menu::orderBy('kategori')->orderBy('nama')->get()
            : collect();

        $mejas = Schema::hasTable('mejas')
            ? Meja::orderBy('nomor_meja')->get()
            : collect();

        $kategoriList = self::KATEGORI;
        $dipilih = collect(old('menu', []))->map(fn ($id) => (int) $id)->all();
        $qtyOld = old('qty', []);

        $lastOrder = null;
        if (session('last_order_id') && Schema::hasTable('orders')) {
            $lastOrder = Order::with(['meja', 'items.menu'])
                ->where('user_id', $request->user()->id)
                ->find(session('last_order_id'));
        }

        $orders = Schema::hasTable('orders')
            ? Order::with(['meja', 'items.menu'])
                ->where('user_id', $request->user()->id)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return view('menu.index', compact(
            'menus',
            'mejas',
            'kategoriList',
            'dipilih',
            'qtyOld',
            'lastOrder',
            'orders'
        ));
    }

    public function order(Request $request)
    {
        $validated = $request->validate([
            'menu' => ['required', 'array', 'min:1'],
            'menu.*' => ['integer', 'exists:menus,id'],
            'meja_id' => ['required', 'integer', 'exists:mejas,id'],
            'qty' => ['nullable', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:1', 'max:99'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'menu.required' => 'Pilih minimal satu menu terlebih dahulu.',
            'menu.min' => 'Pilih minimal satu menu terlebih dahulu.',
            'meja_id.required' => 'Pilih meja yang tersedia terlebih dahulu.',
            'meja_id.exists' => 'Meja yang dipilih tidak ditemukan.',
        ]);

        $selectedIds = array_values(array_unique(array_map('intval', $validated['menu'])));
        $qtyInput = $validated['qty'] ?? [];

        [$order, $meja] = DB::transaction(function () use ($request, $validated, $selectedIds, $qtyInput) {
            $meja = Meja::lockForUpdate()->findOrFail($validated['meja_id']);

            if ($meja->status !== 'Tersedia') {
                throw ValidationException::withMessages([
                    'meja_id' => "Meja {$meja->nomor_meja} sedang {$meja->status}. Silakan pilih meja lain yang tersedia.",
                ]);
            }

            $selectedMenus = Menu::whereIn('id', $selectedIds)->get();
            if ($selectedMenus->isEmpty()) {
                throw ValidationException::withMessages([
                    'menu' => 'Menu yang dipilih tidak valid.',
                ]);
            }

            $totalHarga = 0;
            $itemsData = [];

            foreach ($selectedMenus as $menu) {
                $qty = max(1, min(99, (int) ($qtyInput[$menu->id] ?? 1)));
                $subtotal = $menu->harga * $qty;
                $totalHarga += $subtotal;

                $itemsData[] = [
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'meja_id' => $meja->id,
                'catatan' => $validated['catatan'] ?? null,
                'total_harga' => $totalHarga,
                'status' => 'Diproses',
            ]);

            $order->items()->createMany($itemsData);
            $meja->update(['status' => 'Terisi']);

            return [$order, $meja];
        });

        return redirect()
            ->route('orders.index')
            ->with('success', "Pesanan #{$order->id} berhasil dibuat untuk Meja {$meja->nomor_meja}!")
            ->with('last_order_id', $order->id);
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        if ($order->status !== 'Diproses') {
            return back()->with('error', 'Pesanan ini sudah tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'Dibatalkan']);

            if ($order->meja_id) {
                $meja = Meja::lockForUpdate()->find($order->meja_id);
                if ($meja && $meja->status === 'Terisi') {
                    $meja->update(['status' => 'Tersedia']);
                }
            }
        });

        return back()->with('success', "Pesanan #{$order->id} dibatalkan dan meja kembali tersedia.");
    }
}
