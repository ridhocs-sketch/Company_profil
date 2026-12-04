@extends('admin.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 py-3">
        <h3>Tambah Foto Galeri</h3>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Foto</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Kategori</label>
                    <input type="text" class="form-control" id="category" name="category" value="{{ old('category') }}" placeholder="Contoh: Gerai, Produk, Event">
                </div>

                <div class="mb-3">
                    <label for="caption" class="form-label">Keterangan</label>
                    <textarea class="form-control" id="caption" name="caption" rows="3">{{ old('caption') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">File Foto</label>
                    <input type="file" class="form-control" id="image" name="image" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection