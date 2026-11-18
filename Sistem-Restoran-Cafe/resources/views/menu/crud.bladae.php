<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Menu</title>
    <!-- Memanggil file CSS terpisah -->
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
</head>
<body>
    <div class="container">
        <a href="{{ url('/menu') }}" class="nav-back">← Kembali ke Halaman Pesanan</a>
        <h1>CRUD Menu</h1>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        {{-- Form Tambah / Edit --}}
        <form action="{{ isset($editItem) && $editItem ? route('menus.update', $editItem->id) : route('menus.store') }}" method="POST" class="form-menu">
            @csrf
            @if(isset($editItem) && $editItem)
                @method('PUT')
            @endif

            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama" value="{{ old('nama', $editItem->nama ?? '') }}" placeholder="Contoh: Pasta">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori">
                    @foreach (['Dessert', 'Main Course', 'Drink'] as $k)
                        <option value="{{ $k }}" {{ old('kategori', $editItem->kategori ?? '') == $k ? 'selected' : '' }}>
                            {{ $k }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ old('harga', $editItem->harga ?? '') }}" placeholder="Contoh: 50000">
            </div>

            @if ($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <button type="submit" class="order-btn">
                {{ isset($editItem) && $editItem ? 'Simpan Perubahan' : 'Tambah Menu' }}
            </button>

            @if(isset($editItem) && $editItem)
                <a href="{{ route('menus.index') }}" class="batal-btn">Batal Edit</a>
            @endif
        </form>

        {{-- Tabel Data --}}
        <table class="tabel">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th style="width: 130px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $m)
                    <tr>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->kategori }}</td>
                        <td>Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                        <td style="text-align: center;">
                            <a class="btn-aksi" href="{{ route('menus.index', ['edit' => $m->id]) }}">Edit</a>
                            <form action="{{ route('menus.destroy', $m->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-aksi hapus" onclick="return confirm('Hapus menu ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #888;">Belum ada menu yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>