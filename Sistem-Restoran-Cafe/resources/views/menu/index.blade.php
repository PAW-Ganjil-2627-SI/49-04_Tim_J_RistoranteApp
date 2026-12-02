@extends('layouts.app')
@section('title', 'Menu Restoran')

@push('styles')
<style>
    .menu-card { cursor: pointer; display: block; }
    .menu-card input[type="checkbox"] { display: none; }
    .menu-card .card { transition: transform .15s, box-shadow .15s, border-color .15s, background-color .15s; border: 2px solid transparent; }
    .menu-card:hover .card { transform: translateY(-3px); }
    .menu-card input[type="checkbox"]:checked + .card {
        border-color: #c26d2d;
        background-color: #fffaf3;
        box-shadow: 0 .5rem 1rem rgba(35, 25, 21, .12) !important;
    }
    .menu-card .qty-box { display: none; }
    .menu-card input[type="checkbox"]:checked + .card .qty-box { display: flex; }

    .meja-option { cursor: pointer; display: block; }
    .meja-option input[type="radio"] { display: none; }
    .meja-option .card { transition: border-color .15s, background-color .15s, transform .15s; border: 2px solid var(--rc-border); }
    .meja-option:not(.meja-disabled):hover .card { transform: translateY(-2px); border-color: #c26d2d; }
    .meja-option input[type="radio"]:checked + .card {
        border-color: #c26d2d;
        background-color: #fffaf3;
        box-shadow: 0 .35rem .85rem rgba(35, 25, 21, .1) !important;
    }
    .meja-disabled { cursor: not-allowed; opacity: .6; }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Menu Restoran &amp; Pemesanan</h3>
    <div class="d-flex gap-2">
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('menus.index') }}" class="btn btn-outline-dark">Kelola Menu (CRUD)</a>
        @endif
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Struk Pesanan Terbaru --}}
@if ($lastOrder)
    <div class="card shadow-sm mb-4 border-success">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <span class="badge bg-success mb-1">Pesanan Berhasil Dibuat</span>
                    <h5 class="card-title mb-0">Ringkasan Pesanan #{{ $lastOrder->id }}</h5>
                </div>
                <span class="badge bg-dark">
                    Meja {{ $lastOrder->meja->nomor_meja ?? '-' }}
                    @if ($lastOrder->meja)
                        ({{ $lastOrder->meja->zonasi }})
                    @endif
                </span>
            </div>
            <ul class="list-group list-group-flush mb-3">
                @foreach ($lastOrder->items as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>
                            {{ $item->menu->nama ?? 'Menu' }}
                            <small class="text-muted">x {{ $item->qty }}</small>
                        </span>
                        <span class="fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            @if ($lastOrder->catatan)
                <p class="small text-muted mb-2"><strong>Catatan:</strong> {{ $lastOrder->catatan }}</p>
            @endif
            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                <span class="fw-bold">Total Pembayaran</span>
                <span class="fw-bold fs-5 text-success">Rp {{ number_format($lastOrder->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
@endif

<div class="d-flex flex-wrap gap-2 mb-3 filter">
    @foreach ($kategoriList as $i => $kat)
        <button type="button" data-filter="{{ $kat }}"
                class="btn btn-sm {{ $i === 0 ? 'btn-dark aktif' : 'btn-outline-dark' }}">
            {{ $kat }}
        </button>
    @endforeach
</div>

<form method="POST" action="{{ route('orders.process') }}">
    @csrf

    {{-- 1. Pilih Menu --}}
    <div class="row g-3 menu">
        @forelse ($menus as $item)
            @php
                $isChecked = in_array($item->id, $dipilih);
                $itemQty = max(1, (int) ($qtyOld[$item->id] ?? 1));
            @endphp
            <div class="col-sm-6 col-md-4 col-lg-3 menu-item" data-kategori="{{ $item->kategori }}">
                <label class="menu-card h-100" data-harga="{{ $item->harga }}">
                    <input type="checkbox" name="menu[]" value="{{ $item->id }}"
                           {{ $isChecked ? 'checked' : '' }}>
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge bg-secondary mb-2">{{ $item->kategori }}</span>
                                <h5 class="card-title mb-1">{{ $item->nama }}</h5>
                                <p class="card-text fw-bold mb-0 mt-1">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="qty-box align-items-center justify-content-between gap-2 mt-3 pt-2 border-top">
                                <span class="small text-muted">Jumlah:</span>
                                <div class="input-group input-group-sm" style="width: 112px;">
                                    <button type="button" class="btn btn-outline-dark btn-qty-minus">-</button>
                                    <input type="number"
                                           name="qty[{{ $item->id }}]"
                                           value="{{ $itemQty }}"
                                           min="1"
                                           max="99"
                                           class="form-control text-center qty-input px-1">
                                    <button type="button" class="btn btn-outline-dark btn-qty-plus">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </label>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center text-muted py-4">
                        Belum ada menu yang tersedia.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- 2. Pilih Meja & Catatan --}}
    @php
        $mejaTersediaCount = $mejas->where('status', 'Tersedia')->count();
    @endphp
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="card-title mb-1">Pilih Meja</h5>
                    <p class="small text-muted mb-0">Pilih meja berstatus <strong>Tersedia</strong> untuk pesanan Anda.</p>
                </div>
                <span class="badge bg-success">{{ $mejaTersediaCount }} Meja Tersedia</span>
            </div>

            @if ($mejas->isEmpty())
                <div class="alert alert-warning mb-0">
                    Belum ada data meja yang tersedia. Hubungi admin untuk menambahkan meja terlebih dahulu.
                </div>
            @elseif ($mejaTersediaCount === 0)
                <div class="alert alert-warning mb-3">
                    Saat ini semua meja sedang terisi atau dalam perbaikan.
                </div>
            @endif

            @if ($mejas->isNotEmpty())
                <div class="row g-2 mb-3">
                    @foreach ($mejas as $meja)
                        @php $tersedia = $meja->status === 'Tersedia'; @endphp
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <label class="meja-option h-100 {{ $tersedia ? '' : 'meja-disabled' }}">
                                <input type="radio"
                                       name="meja_id"
                                       value="{{ $meja->id }}"
                                       {{ (int) old('meja_id') === $meja->id ? 'checked' : '' }}
                                       {{ $tersedia ? '' : 'disabled' }}>
                                <div class="card h-100 shadow-none">
                                    <div class="card-body p-2 text-center">
                                        <div class="fw-bold">Meja {{ $meja->nomor_meja }}</div>
                                        <div class="small text-muted">{{ $meja->zonasi }} · {{ $meja->kapasitas }} org</div>
                                        <div class="mt-1">
                                            @if ($meja->status === 'Tersedia')
                                                <span class="badge bg-success">Tersedia</span>
                                            @elseif ($meja->status === 'Terisi')
                                                <span class="badge bg-warning text-dark">Terisi</span>
                                            @else
                                                <span class="badge bg-danger">Maintenance</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif

            <div>
                <label for="catatan" class="form-label">Catatan Pesanan (Opsional)</label>
                <input type="text" id="catatan" name="catatan" class="form-control"
                       value="{{ old('catatan') }}" placeholder="Contoh: Tidak pedas, es dipisah">
            </div>
        </div>
    </div>

    {{-- 3. Ringkasan Live & Tombol Pesan --}}
    <div class="card shadow-sm mt-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-muted small"><span id="jumlah">0</span> Item Dipilih</div>
                <h4 class="mb-0" id="total">Rp 0</h4>
            </div>
            <button type="submit" class="btn btn-primary"
                    {{ ($menus->isEmpty() || $mejaTersediaCount === 0) ? 'disabled' : '' }}>
                Pesan Sekarang
            </button>
        </div>
    </div>
</form>

{{-- 4. Riwayat Pesanan Saya --}}
@if ($orders->isNotEmpty())
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Pesanan Saya Terbaru</h5>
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
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    const menuItems = document.querySelectorAll('.menu-item');
    const menuCards = document.querySelectorAll('.menu-card');
    const filterButtons = document.querySelectorAll('.filter button');

    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const kategori = btn.dataset.filter;

            filterButtons.forEach(function (b) {
                b.classList.remove('btn-dark', 'aktif');
                b.classList.add('btn-outline-dark');
            });
            btn.classList.remove('btn-outline-dark');
            btn.classList.add('btn-dark', 'aktif');

            menuItems.forEach(function (item) {
                const show = kategori === 'ALL' || item.dataset.kategori === kategori;
                item.classList.toggle('d-none', !show);
            });
        });
    });

    function hitungTotal() {
        let jumlah = 0;
        let total = 0;

        menuCards.forEach(function (card) {
            const checkbox = card.querySelector('input[type="checkbox"]');
            const qtyInput = card.querySelector('.qty-input');
            const harga = parseInt(card.dataset.harga, 10) || 0;

            if (checkbox.checked) {
                const qty = Math.max(1, Math.min(99, parseInt(qtyInput.value, 10) || 1));
                qtyInput.value = qty;
                jumlah += qty;
                total += harga * qty;
            }
        });

        document.getElementById('jumlah').textContent = jumlah;
        document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    menuCards.forEach(function (card) {
        const checkbox = card.querySelector('input[type="checkbox"]');
        const qtyInput = card.querySelector('.qty-input');
        const btnMinus = card.querySelector('.btn-qty-minus');
        const btnPlus = card.querySelector('.btn-qty-plus');
        const qtyBox = card.querySelector('.qty-box');

        // Cegah klik di area stepper ikut meng-uncheck kartu
        qtyBox.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
        });

        checkbox.addEventListener('change', hitungTotal);

        btnPlus.addEventListener('click', function () {
            const current = parseInt(qtyInput.value, 10) || 1;
            qtyInput.value = Math.min(99, current + 1);
            hitungTotal();
        });

        btnMinus.addEventListener('click', function () {
            const current = parseInt(qtyInput.value, 10) || 1;
            if (current <= 1) {
                checkbox.checked = false;
                qtyInput.value = 1;
            } else {
                qtyInput.value = current - 1;
            }
            hitungTotal();
        });

        qtyInput.addEventListener('input', hitungTotal);
    });

    hitungTotal();
</script>
@endpush
