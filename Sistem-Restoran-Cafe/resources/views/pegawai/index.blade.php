@extends('layouts.app')
@section('title', 'Staff & Pegawai')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Staff &amp; Pegawai</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
        <a href="{{ route('pegawai.create') }}" class="btn btn-dark">+ Tambah Pegawai</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Posisi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pegawai as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->kontak }}</td>
                        <td>{{ $p->posisi }}</td>
                        <td class="text-end">
                            <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                            <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pegawai ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pegawai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection