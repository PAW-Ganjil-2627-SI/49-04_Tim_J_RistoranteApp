<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('supplier.index', compact('suppliers'));
    }

    // Form tambah -> resources/views/supplier/form.blade.php
    public function create()
    {
        $supplier = new Supplier();
        return view('supplier.form', compact('supplier'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_supplier'   => 'required|string|max:100',
            'jenis_pasokan'   => 'required|in:Bahan Segar,Bahan Kering',
            'alamat_toko'     => 'required|string|max:255',
            'kontak'          => 'required|string|max:30',
            'kategori_produk' => 'nullable|string|max:100',
        ]);

        Supplier::create($data);
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    
    public function edit(Supplier $supplier)
    {
        return view('supplier.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'nama_supplier'   => 'required|string|max:100',
            'jenis_pasokan'   => 'required|in:Bahan Segar,Bahan Kering',
            'alamat_toko'     => 'required|string|max:255',
            'kontak'          => 'required|string|max:30',
            'kategori_produk' => 'nullable|string|max:100',
        ]);

        $supplier->update($data);
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus.');
    }
}