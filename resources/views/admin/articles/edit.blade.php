@extends('admin.template')

@section('content')
<div class="container mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-3">Edit Artikel / Berita</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Judul Artikel / Berita</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $article->title) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="category" name="category" value="{{ old('category', $article->category) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="published_at" class="form-label">Tanggal Terbit</label>
                        <input type="date" class="form-control" id="published_at" name="published_at" value="{{ old('published_at', $article->published_at) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="Published" {{ old('status', $article->status) === 'Published' ? 'selected' : '' }}>Published</option>
                            <option value="Draft" {{ old('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="image" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="image" name="image">
                        @if ($article->image)
                            <div class="mt-2">
                                <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="img-thumbnail" style="max-width: 120px;">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="excerpt" class="form-label">Ringkasan Singkat (Opsional)</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="2">{{ old('excerpt', $article->excerpt) }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="content" class="form-label">Isi Artikel / Berita</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content', $article->content) }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Ubah</button>
                        <a href="{{ route('articles.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection