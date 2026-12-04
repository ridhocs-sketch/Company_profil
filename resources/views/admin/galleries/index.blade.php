@extends('admin.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 py-3">
        <h3>Data Galeri</h3>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">Tambah Foto</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th width="120">Foto</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th width="160">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($galleries as $index => $gallery)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" class="img-thumbnail bg-light" style="width: 85px; height: 65px; object-fit: contain;">
                                </td>
                                <td>{{ $gallery->title }}</td>
                                <td>{{ $gallery->category ?? '-' }}</td>
                                <td>{{ $gallery->caption ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus foto ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada data galeri.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection