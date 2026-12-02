@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h3 class="mb-0">Data Supplier Bahan Baku</h3>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
    <a href="{{ route('supplier.create') }}" class="btn btn-hijau">+ Tambah Supplier</a>
  </div>
</div>

@if (session('success'))
  <div class="alert-sukses">{{ session('success') }}</div>
@endif

<table>
  <thead>
    <tr>
      <th>#</th><th>Nama</th><th>Jenis Pasokan</th><th>Alamat Toko</th><th>Kontak</th><th>Kategori</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($suppliers as $i => $supplier)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $supplier->nama_supplier }}</td>
        <td>{{ $supplier->jenis_pasokan }}</td>
        <td>{{ $supplier->alamat_toko }}</td>
        <td>{{ $supplier->kontak }}</td>
        <td>{{ $supplier->kategori_produk ?? '-' }}</td>
        <td>
          <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-kecil btn-edit">Edit</a>
                    @if (auth()->user()->role === 'admin')
            <form action="{{ route('supplier.destroy', $supplier) }}" method="POST" class="form-hapus">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-kecil btn-hapus" onclick="return confirm('Hapus data ini?')">Hapus</button>
            </form>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="kosong">Belum ada data</td></tr>
    @endforelse
  </tbody>
</table>
@endsection