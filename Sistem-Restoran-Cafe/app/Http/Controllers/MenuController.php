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

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">{{ $editItem ? 'Edit Menu' : 'Tambah Menu' }}</h5>

        <form action="{{ $editItem ? route('menus.update', $editItem->id) : route('menus.store') }}" method="POST">
            @csrf
            @if ($editItem)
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
                            <option value="{{ $k }}"