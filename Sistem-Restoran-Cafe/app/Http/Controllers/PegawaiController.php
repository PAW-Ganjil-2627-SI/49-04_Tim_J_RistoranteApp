<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'   => 'required|string|max:100',
            'kontak' => 'required|string|max:50',
            'posisi' => 'required|in:Chef,Waiter,Kasir',
        ];
    }

    public function index()
    {
        $pegawai = Pegawai::orderBy('nama')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('pegawai.create');
    }

    public function store(Request $request)
    {
        Pegawai::create($request->validate($this->rules()));

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, string $id)
    {
        Pegawai::findOrFail($id)->update($request->validate($this->rules()));

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Pegawai::findOrFail($id)->delete();

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil dihapus.');
    }
}