@extends('layouts.main')

@section('content')
<div class="container py-5">
    <!-- Header Halaman -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-danger">Katalog Menu Mixue</h2>
        <p class="text-muted">Pilih minuman dan es krim favoritmu di bawah ini</p>
    </div>

    <!-- Grid Produk (1 Row, banyak Col) -->
    <div class="row g-4">
        @foreach($products as $product)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">
                    <div class="text-center p-3 bg-light rounded-top">
                        <img src="{{ asset($product->image) }}" class="card-img-top img-fluid" alt="{{ $product->name }}" style="height: 220px; object-fit: contain;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger fs-6">{{ $product->category }}</span>
                            <small class="text-warning fw-bold fs-6">⭐ {{ $product->rating }}</small>
                        </div>
                        <h5 class="card-title fw-bold text-dark mt-2">{{ $product->name }}</h5>
                        <p class="card-text text-muted small flex-grow-1">{{ $product->description }}</p>
                        <div class="pt-2 border-top mt-2">
                            <p class="fw-bold text-danger fs-5 mb-0">{{ $product->price }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection