@extends('admin.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 py-3">
        <h3>Data Menu</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.export-pdf') }}" target="_blank" class="btn btn-danger">Export PDF</a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Menu</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered" id="tabel_project">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Image</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Description</th>
                        <th>Rating</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($project->image)
                                <img src="{{ asset($project->image) }}" alt="{{ $project->name }}" class="img-thumbnail" style="max-width: 100px;">
                            @else
                                <span>No Image</span>
                            @endif
                        </td>
                        <td>{{ $project->name }}</td>
                        <td>{{ $project->category }}</td>
                        <td>{{ $project->price }}</td>
                        <td>{{ $project->description }}</td>
                        <td>
                            <span class="badge bg-success">{{ $project->rating }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</button>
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
        $('#tabel_project').DataTable();
    });
</script>
@endsection