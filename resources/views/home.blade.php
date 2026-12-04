@extends('layouts.main')

@section('title', 'Beranda')

@section('content')
    <!-- HERO SECTION -->
    <section class="py-5 bg-white border-bottom">
        <div class="container py-3">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-danger-subtle text-mixue fw-semibold px-3 py-2 mb-3">
                        Mixue Ice Cream & Tea
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        {{ $profile->company_name ?? 'Selamat Datang di Mixue Indonesia' }}
                    </h1>
                    <p class="lead text-muted mb-4">
                        {{ $profile->tagline ?? ($profile->description ?? 'Nikmati es krim lembut, milk tea segar, dan berbagai pilihan minuman favorit dengan harga bersahabat.') }}
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('products') }}" class="btn btn-mixue px-4 py-2">
                            Lihat Menu Produk
                        </a>
                        <a href="{{ route('about') }}" class="btn btn-outline-secondary px-4 py-2">
                            Tentang Kami
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        @if(!empty($profile?->image))
                            <img src="{{ asset('storage/' . $profile->image) }}"
                                 alt="{{ $profile->company_name ?? 'Mixue' }}"
                                 class="img-fluid w-100 p-2"
                                 style="max-height: 360px; object-fit: contain;">
                        @else
                            <img src="{{ asset('img/ice cream cone.jpg') }}"
                                 alt="Mixue Ice Cream Cone"
                                 class="img-fluid w-100 p-2"
                                 style="max-height: 200px; object-fit: contain;">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUK UNGGULAN -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Menu Unggulan</h2>
                    <p class="text-muted mb-0">Pilihan menu favorit yang paling banyak diminati.</p>
                </div>
                <a href="{{ route('products') }}" class="btn btn-outline-danger btn-sm">
                    Semua Menu
                </a>
            </div>

            <div class="row g-4">
                @forelse($topProducts ?? [] as $product)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            @if(!empty($product->image))
                                <img src="{{ str_starts_with($product->image, 'img/') ? asset($product->image) : asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="card-img-top"
                                     style="height: 210px; object-fit: cover;">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-light text-dark border align-self-start mb-2">
                                    {{ $product->category ?? 'Menu' }}
                                </span>
                                <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($product->description, 95) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="fw-bold text-mixue">{{ $product->price }}</span>
                                    @if(!empty($product->rating))
                                        <span class="small text-warning fw-semibold">★ {{ $product->rating }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center mb-0">
                            Belum ada data menu unggulan untuk ditampilkan.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ARTIKEL / BERITA TERBARU -->
    <section class="py-4 pb-5">
        <div class="container">
            <div class="mb-4">
                <h2 class="fw-bold mb-1">Artikel & Promo Terbaru</h2>
                <p class="text-muted mb-0">Informasi dan kabar terbaru seputar Mixue.</p>
            </div>

            <div class="row g-4">
                @forelse($articles ?? [] as $article)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            @if(!empty($article->image))
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     alt="{{ $article->title }}"
                                     class="card-img-top"
                                     style="height: 180px; object-fit: cover;">
                            @endif
                            <div class="card-body">
                                <span class="badge bg-danger-subtle text-mixue mb-2">
                                    {{ $article->category ?? 'Info' }}
                                </span>
                                <h5 class="card-title fw-bold">{{ $article->title }}</h5>
                                <p class="card-text text-muted small">
                                    {{ $article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center mb-0">
                            Belum ada artikel atau berita yang dipublikasikan.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection