@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h3 class="mb-1">Dashboard Admin</h3>
<p class="text-muted mb-4">Selamat datang, {{ auth()->user()->name }}. Pilih modul di bawah.</p>

@php
    $modules = [
        ['title' => 'Staff & Pegawai',     'desc' => 'Kelola data staff dan pegawai',        'icon' => '👥', 'routes' => ['pegawai.index', 'staff.index', 'staffs.index']],
        ['title' => 'Buku Menu',           'desc' => 'Kelola daftar menu makanan & minuman', 'icon' => '🍽️', 'routes' => ['menus.index']],
        ['title' => 'Master Meja & Area',  'desc' => 'Kelola meja dan area',                 'icon' => '🪑', 'routes' => ['meja.index', 'mejas.index', 'tables.index', 'area.index']],
        ['title' => 'Supplier Bahan Baku', 'desc' => 'Kelola supplier bahan baku',           'icon' => '🚚', 'routes' => ['supplier.index']],
    ];
@endphp

<div class="row g-3">
    @foreach ($modules as $m)
        @php $target = collect($m['routes'])->first(fn ($r) => Route::has($r)); @endphp
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 shadow-sm {{ $target ? '' : 'opacity-50' }}">
                <div class="card-body">
                    <div class="fs-1 mb-2">{{ $m['icon'] }}</div>
                    <h5 class="card-title">{{ $m['title'] }}</h5>
                    <p class="card-text text-muted">{{ $m['desc'] }}</p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    @if ($target)
                        <a href="{{ route($target) }}" class="btn btn-dark w-100">Buka</a>
                    @else
                        <button class="btn btn-outline-secondary w-100" disabled>Segera hadir</button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection