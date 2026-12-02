@extends('layouts.app')
@section('title', 'Dashboard User')

@section('content')
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm mb-4 user-hero-card">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3 p-4">
        <div>
            <span class="badge user-hero-badge mb-2">Selamat Datang</span>
            <h3 class="mb-1">Halo, {{ auth()->user()->name }}!</h3>
            <p class="text-muted mb-0">
                Pilih hidangan favorit Anda melalui Buku Menu dan pilih meja yang tersedia untuk memesan.
            </p>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-primary">
            Pesan Menu Sekarang
        </a>
    </div>
</div>

{{-- Ringkasan Cepat --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Menu Tersedia</div>
                <div class="fs-3 fw-bold">{{ $menus->count() }}</div>
                <div class="small text-muted mt-1">
                    {{ $kategoriRingkas->get('Main Course', 0) }} Main Course ·
                    {{ $kategoriRingkas->get('Dessert', 0) }} Dessert ·
                    {{ $kategoriRingkas->get('Drink', 0) }} Drink
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Meja Tersedia</div>
                <div class="fs-3 fw-bold text-success">{{ $mejaTersedia }}</div>
                <div class="small text-muted mt-1">
                    dari total {{ $mejas->count() }} meja terdaftar
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <div class="text-muted small mb-1">Akses Cepat</div>
                    <h5 class="card-title mb-1">Pemesanan Menu</h5>
                    <p class="small text-muted mb-2">Pilih menu, atur jumlah, dan tentukan meja pilihan Anda.</p>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-dark btn-sm w-100">Buka Menu Restoran</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Daftar Menu Pilihan --}}
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Daftar Menu</h5>
                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-dark">Lihat &amp; Pesan</a>
                </div>

                @if ($menus->isEmpty())
                    <p class="text-muted text-center py-4 mb-0">Belum ada menu yang tersedia saat ini.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Kategori</th>
                                    <th class="text-end">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($menus->take(6) as $menu)
                                    <tr>
                                        <td class="fw-semibold">{{ $menu->nama }}</td>
                                        <td><span class="badge bg-secondary">{{ $menu->kategori }}</span></td>
                                        <td class="text-end">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($menus->count() > 6)
                        <div class="text-muted small mt-2">
                            Menampilkan 6 dari {{ $menus->count() }} menu. Klik <strong>Lihat &amp; Pesan</strong> untuk melihat semua.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    {{-- Info Ketersediaan Meja --}}
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Ketersediaan Meja</h5>
                    <span class="badge bg-success">{{ $mejaTersedia }} Tersedia</span>
                </div>

                @if ($mejas->isEmpty())
                    <p class="text-muted text-center py-4 mb-0">Belum ada data meja yang tersedia.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Meja</th>
                                    <th>Area</th>
                                    <th>Kapasitas</th>
                                    <th class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mejas as $meja)
                                    <tr>
                                        <td class="fw-semibold">{{ $meja->nomor_meja }}</td>
                                        <td>{{ $meja->zonasi }}</td>
                                        <td>{{ $meja->kapasitas }} org</td>
                                        <td class="text-end">
                                            @if ($meja->status === 'Tersedia')
                                                <span class="badge bg-success">Tersedia</span>
                                            @elseif ($meja->status === 'Terisi')
                                                <span class="badge bg-warning text-dark">Terisi</span>
                                            @else
                                                <span class="badge bg-danger">Maintenance</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Pesanan Saya --}}
<div class="card shadow-sm mt-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">Pesanan Saya Terbaru</h5>
            <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">+ Buat Pesanan</a>
        </div>

        @if ($orders->isEmpty())
            <p class="text-muted text-center py-3 mb-0">Belum ada pesanan. Klik <strong>+ Buat Pesanan</strong> untuk memesan menu dan memilih meja.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Meja</th>
                            <th>Menu</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->id }}</td>
                                <td>
                                    @if ($order->meja)
                                        Meja {{ $order->meja->nomor_meja }} ({{ $order->meja->zonasi }})
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @foreach ($order->items as $item)
                                        <div>{{ $item->menu->nama ?? 'Menu' }} x{{ $item->qty }}</div>
                                    @endforeach
                                    @if ($order->catatan)
                                        <small class="text-muted">Catatan: {{ $order->catatan }}</small>
                                    @endif
                                </td>
                                <td class="fw-semibold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    @if ($order->status === 'Diproses')
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif ($order->status === 'Selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-secondary">Dibatalkan</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if ($order->status === 'Diproses')
                                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Batalkan pesanan ini dan kosongkan meja?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                        </form>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
