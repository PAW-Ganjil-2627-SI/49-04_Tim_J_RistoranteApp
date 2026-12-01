@extends('layouts.app')
@section('title', 'Buku Menu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Buku Menu</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">Lihat Menu Pesanan</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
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
                    <label for="nama" class="form-label">Nama Menu</label>
                    <input type="text" id="nama" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $editItem->nama ?? '') }}"
                           placeholder="Contoh: Pasta" required>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select id="kategori" name="kategori"
                            class="form-select @error('kategori') is-invalid @enderror" required>
                        @foreach (['Dessert', 'Main Course', 'Drink'] as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $editItem->kategori ?? '') === $k)>
                                {{ $k }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" id="harga" name="harga" min="1"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga', $editItem->harga ?? '') }}"
                           placeholder="Contoh: 50000" required>
                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mt-3 mb-0 py-2">{{ $errors->first() }}</div>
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
                    <th>#</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $m)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $m->nama }}</td>
                        <td><span class="badge bg-secondary">{{ $m->kategori }}</span></td>
                        <td>Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('menus.index', ['edit' => $m->id]) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                            <form action="{{ route('menus.destroy', $m->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada menu yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
