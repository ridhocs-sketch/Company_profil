@extends('admin.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3 py-3">
        <h3>Data Artikel / Berita</h3>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Tambah Artikel</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered" id="tabel_article">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Image</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($articles as $article)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($article->image)
                                <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="img-thumbnail" style="max-width: 100px;">
                            @else
                                <span>No Image</span>
                            @endif
                        </td>
                        <td>{{ $article->title }}</td>
                        <td>{{ $article->category }}</td>
                        <td class="text-nowrap">{{ $article->published_at }}</td>
                        <td>
                            <span class="badge {{ $article->status === 'Published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $article->status }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
<script>
    $(document).ready(function() {
        $('#tabel_article').DataTable();
    });
</script>
@endsection