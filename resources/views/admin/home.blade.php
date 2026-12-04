@extends('admin.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 py-3">
        <div>
            <h3 class="mb-1">Admin Dashboard</h3>
            <p class="text-muted mb-0">Ringkasan data dan menu pengelolaan sistem Company Profile Mixue.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total Data Menu</div>
                    <h2 class="fw-bold mb-2">{{ $totalMenu ?? 0 }}</h2>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-danger">Kelola Menu</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total Artikel / Berita</div>
                    <h2 class="fw-bold mb-2">{{ $totalArtikel ?? 0 }}</h2>
                    <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-danger">Kelola Artikel</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total Profil Perusahaan</div>
                    <h2 class="fw-bold mb-2">{{ $totalProfil ?? 0 }}</h2>
                    <a href="{{ route('admin.company-profile.index') }}" class="btn btn-sm btn-outline-danger">Kelola Profil</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total Galeri</div>
                    <h2 class="fw-bold mb-2">{{ $totalGaleri ?? 0 }}</h2>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-sm btn-outline-danger">Kelola Galeri</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-semibold py-3">
            Menu Pengelolaan Sistem
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('projects.index') }}" class="btn btn-danger">Data Menu</a>
                <a href="{{ route('admin.projects.export-pdf') }}" target="_blank" class="btn btn-outline-danger">Export PDF Menu</a>
                <a href="{{ route('articles.index') }}" class="btn btn-danger">Artikel / Berita</a>
                <a href="{{ route('admin.company-profile.index') }}" class="btn btn-danger">Profil Perusahaan</a>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-danger">Galeri</a>
            </div>
        </div>
    </div>
</div>
@endsection\