@extends('layouts.app')

@section('title', 'Edit Meja')

@section('content')
<h3 class="mb-3">Edit Meja</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('meja.update', $meja->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nomor Meja</label>
                <input type="text" name="nomor_meja" value="{{ old('nomor_meja', $meja->nomor_meja) }}" maxlength="10"
                       class="form-control @error('nomor_meja') is-invalid @enderror">
                @error('nomor_meja') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas" value="{{ old('kapasitas', $meja->kapasitas) }}" min="1"
                       class="form-control @error('kapasitas') is-invalid @enderror">
                @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Zonasi</label>
                <select name="zonasi" class="form-select @error('zonasi') is-invalid @enderror">
                    @foreach (['Indoor', 'VIP'] as $z)
                        <option value="{{ $z }}" @selected(old('zonasi', $meja->zonasi) === $z)>{{ $z }}</option>
                    @endforeach
                </select>
                @error('zonasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    @foreach (['Tersedia', 'Terisi', 'Maintenance'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $meja->status) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Perbarui</button>
                <a href="{{ route('meja.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection