@extends('layouts.main')

@section('content')
<h3>{{ $supplier->exists ? 'Edit' : 'Tambah' }} Supplier Bahan Baku</h3>

@if ($errors->any())
  <div class="alert-error">
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ $supplier->exists ? route('supplier.update', $supplier) : route('supplier.store') }}" method="POST">
  @csrf
  @if ($supplier->exists)
    @method('PUT')
  @endif

  <div>
    <label for="nama_supplier">Nama Supplier</label>
    <input type="text" id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required>
  </div>

  <div>
    <label for="jenis_pasokan">Jenis Pasokan</label>
    <select id="jenis_pasokan" name="jenis_pasokan" required>
      <option value="Bahan Segar" @selected(old('jenis_pasokan', $supplier->jenis_pasokan) === 'Bahan Segar')>Bahan Segar</option>
      <option value="Bahan Kering" @selected(old('jenis_pasokan', $supplier->jenis_pasokan) === 'Bahan Kering')>Bahan Kering</option>
    </select>
  </div>

  <div>
    <label for="alamat_toko">Alamat Toko</label>
    <input type="text" id="alamat_toko" name="alamat_toko" value="{{ old('alamat_toko', $supplier->alamat_toko) }}" required>
  </div>

  <div>
    <label for="kontak">Kontak</label>
    <input type="text" id="kontak" name="kontak" value="{{ old('kontak', $supplier->kontak) }}" required>
  </div>

  <div>
    <label for="kategori_produk">Kategori Produk</label>
    <input type="text" id="kategori_produk" name="kategori_produk" value="{{ old('kategori_produk', $supplier->kategori_produk) }}">
  </div>

  <button type="submit" class="btn btn-hijau">Simpan</button>
  <a href="{{ route('supplier.index') }}" class="btn btn-batal">Batal</a>
</form>
@endsection