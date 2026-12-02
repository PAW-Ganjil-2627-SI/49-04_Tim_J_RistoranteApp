<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tables</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="meja-page">

<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h2 class="mb-0">Manage Tables</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="row mb-3 align-items-center">

        <div class="col-md-6">
            <a href="{{ route('meja.create') }}"
               class="btn btn-primary">
                Add Table
            </a>
        </div>

        <div class="col-md-6">
            <form action="{{ route('meja.index') }}" method="GET"
                  class="d-flex justify-content-end">

                <input type="text"
                       name="search"
                       class="form-control me-2"
                       placeholder="Search Table"
                       value="{{ request('search') }}"
                       style="max-width: 220px;">

                <button type="submit" class="btn btn-primary">
                    Search
                </button>
            </form>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>Id</th>
                    <th>Table Name</th>
                    <th>Capacity</th>
                    <th>Zonasi</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($mejas as $meja)
                    <tr>
                        <td>{{ $meja->id }}</td>

                        <td>{{ $meja->nomor_meja }}</td>

                        <td>{{ $meja->kapasitas }}</td>

                        <td>
                            {{ $meja->zonasi }}
                        </td>

                        <td>
                            @if($meja->status == 'Tersedia')
                                <span class="badge bg-success">
                                    Tersedia
                                </span>
                            @elseif($meja->status == 'Terisi')
                                <span class="badge bg-warning text-dark">
                                    Terisi
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Maintenance
                                </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('meja.edit', $meja->id) }}"
                               class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('meja.destroy', $meja->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Data meja belum tersedia.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

    <div class="d-flex justify-content-end">
        {{ $mejas->links('pagination::bootstrap-5') }}
    </div>

</div>

</body>
</html>