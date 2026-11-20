@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h3>Dashboard Admin</h3>
<p>Selamat datang, {{ auth()->user()->name }}. Menu modul akan ditambahkan di sini.</p>
@endsection