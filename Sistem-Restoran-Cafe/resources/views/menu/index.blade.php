@extends('layouts.app')
@section('title', 'Menu Restoran')

@push('styles')
<style>
    .menu-card { cursor: pointer; display: block; }
    .menu-card input[type="checkbox"] { display: none; }
    .menu-card .card { transition: transform .15s, box-shadow .15s, border-color .15s, background-color .15s; border: 2px solid transparent; }
    .menu-card:hover .card { transform: translateY(-3px); }
    .menu-card input:checked + .card {
        border-color: #c26d2d;
        background-color: #fffaf3;
        box-shadow: 0 .5rem 1rem rgba(35, 25, 21, .12) !important;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Menu Restoran</h3>
    <div class="d-flex gap-2">
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('menus.index') }}" class="btn btn-outline-dark">Kelola Menu (CRUD)</a>
        @endif
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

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
    <div class="row g-3 menu">
        @forelse ($menus as $item)
            <div class="col-sm-6 col-md-4 col-lg-3 menu-item" data-kategori="{{ $item->kategori }}">
                <label class="menu-card h-100" data-harga="{{ $item->harga }}">
                    <input type="checkbox" name="menu[]" value="{{ $item->id }}"
                           {{ in_array($item->id, $dipilih) ? 'checked' : '' }}>
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge bg-secondary mb-2">{{ $item->kategori }}</span>
                                <h5 class="card-title mb-1">{{ $item->nama }}</h5>
                            </div>
                            <p class="card-text fw-bold mb-0 mt-2">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>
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

    <div class="card shadow-sm mt-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-muted small"><span id="jumlah">{{ count($dipilih) }}</span> Item Dipilih</div>
                <h4 class="mb-0" id="total">Rp {{ number_format($total, 0, ',', '.') }}</h4>
            </div>
            <button type="submit" class="btn btn-dark">Lihat Pesanan</button>
        </div>
        @if ($errors->has('menu'))
            <div class="card-footer bg-danger-subtle text-danger small">
                {{ $errors->first('menu') }}
            </div>
        @endif
    </div>
</form>

@if (!empty($ringkasan) && count($ringkasan) > 0)
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Ringkasan Pesanan</h5>
            <ul class="list-group list-group-flush mb-3">
                @foreach ($ringkasan as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>{{ $item->nama }} <small class="text-muted">({{ $item->kategori }})</small></span>
                        <span class="fw-semibold">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                <span class="fw-bold">Total Pembayaran</span>
                <span class="fw-bold fs-5 text-success">Rp {{ number_format($total, 0, ',', '.') }}</span>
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
            if (card.querySelector('input[type="checkbox"]').checked) {
                jumlah++;
                total += parseInt(card.dataset.harga, 10) || 0;
            }
        });

        document.getElementById('jumlah').textContent = jumlah;
        document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    menuCards.forEach(function (card) {
        card.querySelector('input[type="checkbox"]').addEventListener('change', hitungTotal);
    });
</script>
@endpush
