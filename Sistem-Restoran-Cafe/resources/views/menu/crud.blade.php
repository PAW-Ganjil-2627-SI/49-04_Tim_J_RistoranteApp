@extends('layouts.app')
@section('title', 'Buku Menu')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Buku Menu</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Form Tambah / Edit --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">
            {{ isset($editItem) && $editItem ? 'Edit Menu' : 'Tambah Menu' }}
        </h5>

        <form action="{{ isset($editItem) && $editItem ? route('menus.update', $editItem->id) : route('menus.store') }}" method="POST">
            @csrf
            @if (isset($editItem) && $editItem)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ old('nama', $editItem->nama ?? '') }}" placeholder="Contoh: Pasta">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        @foreach (['Dessert', 'Main Course', 'Drink'] as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $editItem->kategori ?? '') == $k)>
                                {{ $k }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control"
                           value="{{ old('harga', $editItem->harga ?? '') }}" placeholder="Contoh: 50000">
                </div>
            </div>

            @if ($errors->any())
                <div class="text-danger mt-3">{{ $errors->first() }}</div>
            @endif

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-dark">
                    {{ isset($editItem) && $editItem ? 'Simpan Perubahan' : 'Tambah Menu' }}
                </button>
                @if (isset($editItem) && $editItem)
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Batal Edit</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $m)
                    <tr>
                        <td>{{ $m->nama }}</td>