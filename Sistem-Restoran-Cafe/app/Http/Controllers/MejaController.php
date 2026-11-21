<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    // Menampilkan seluruh data meja
    
    public function index(Request $request)
    {
        $mejas = Meja::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nomor_meja', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('meja.index', compact('mejas'));
    }


    // Menampilkan form tambah meja
    public function create()
    {
        return view('meja.create');
    }

    // Menyimpan data meja baru
    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|max:10',
            'kapasitas' => 'required|integer|min:1',
            'zonasi' => 'required|in:Indoor,VIP',
            'status' => 'required|in:Tersedia,Terisi,Maintenance',
        ]);

        Meja::create($request->only([
            'nomor_meja',
            'kapasitas',
            'zonasi',
            'status',
        ]));

        return redirect()
            ->route('meja.index')
            ->with('success', 'Data meja berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Meja $meja)
    {
        return view('meja.edit', compact('meja'));
    }

    // Memperbarui data meja
    public function update(Request $request, Meja $meja)
    {
        $request->validate([
            'nomor_meja' => 'required|max:10',
            'kapasitas' => 'required|integer|min:1',
            'zonasi' => 'required|in:Indoor,VIP',
            'status' => 'required|in:Tersedia,Terisi,Maintenance',
        ]);

        $meja->update($request->only([
            'nomor_meja',
            'kapasitas',
            'zonasi',
            'status',
        ]));

        return redirect()
            ->route('meja.index')
            ->with('success', 'Data meja berhasil diperbarui!');
    }

    // Menghapus data meja
    public function destroy(Meja $meja)
    {
        $meja->delete();

        return redirect()
            ->route('meja.index')
            ->with('success', 'Data meja berhasil dihapus!');
    }
}