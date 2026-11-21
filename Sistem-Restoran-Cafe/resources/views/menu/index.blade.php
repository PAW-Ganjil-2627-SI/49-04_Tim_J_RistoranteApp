@extends('layouts.app')
@section('title', 'Menu Restoran')

@push('styles')
<style>
    .menu-card { cursor: pointer; display: block; }
    .menu-card input[type="checkbox"] { display: none; }
    .menu-card .card { transition: transform .15s, box-shadow .15s; border: 2px solid transparent; }
    .menu-card:hover .card { transform: translateY(-3px); }
    .menu-card input:checked + .card { border-color: #212529; box-shadow: 0 .5rem 1rem rgba(0,0,0,.15); }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Menu Restoran</h3>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('menus.index') }}" class="btn btn-outline-dark">Kelola Menu (CRUD)</a>
    @endif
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