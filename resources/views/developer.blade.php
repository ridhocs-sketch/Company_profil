@extends('layouts.main')

@section('title', 'Developer Profile')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <!-- 1 CARD UTAMA DEVELOPER PROFILE -->
            <div class="card border-0 shadow rounded-4 text-center p-4">
                <div class="position-relative d-inline-block mx-auto mb-3">
                    <img src="{{ asset('img/pp.jpg') }}" class="rounded-circle border border-4 border-danger shadow-sm" style="width: 130px; height: 130px; object-fit: cover;" alt="Developer Photo">
                </div>
                <h4 class="fw-bold mb-1">{{ $developer['name'] }}</h4>
                <p class="badge bg-danger fs-6 mb-3">{{ $developer['role'] }}</p>
                
                <hr class="my-3">

                <div class="text-start px-3">
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">NIM</small>
                        <span class="fw-bold fs-6 text-dark">{{ $developer['nim'] }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Program Studi</small>
                        <span class="fw-bold fs-6 text-dark">{{ $developer['prodi'] }}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block fw-semibold">Universitas</small>
                        <span class="fw-bold fs-6 text-dark">{{ $developer['university'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection