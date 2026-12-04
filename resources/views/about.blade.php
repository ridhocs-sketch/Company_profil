@extends('layouts.main')

@section('title', 'Tentang Kami')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold text-mixue mb-3">
                Sejarah &amp; Perjalanan {{ !empty($profile?->company_name) ? $profile->company_name : 'Mixue' }}
            </h2>

            @if (!empty($profile?->description))
                <p class="text-secondary">{!! nl2br(e($profile->description)) !!}</p>
            @else
                <p class="text-secondary">Didirikan sejak tahun 1997, Mixue Bingcheng (Mixue) berkomitmen untuk menyediakan produk es krim dan minuman teh segar yang manis, berkualitas tinggi, namun dengan harga yang sangat terjangkau bagi seluruh lapisan masyarakat.</p>
                <p class="text-secondary">Dengan karakter ikonik Snow King, Mixue telah berkembang pesat hingga memiliki puluhan ribu gerai yang tersebar di berbagai negara di seluruh dunia.</p>
            @endif

            @if (!empty($profile?->address) || !empty($profile?->email) || !empty($profile?->phone))
                <div class="mt-3 small text-muted">
                    @if (!empty($profile?->address))
                        <div class="mb-1"><strong>Alamat:</strong> {{ $profile->address }}</div>
                    @endif
                    @if (!empty($profile?->phone))
                        <div class="mb-1"><strong>Telepon / WhatsApp:</strong> {{ $profile->phone }}</div>
                    @endif
                    @if (!empty($profile?->email))
                        <div><strong>Email:</strong> {{ $profile->email }}</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-md-6 text-center">
            @if (!empty($profile?->image))
                <div class="mb-3">
                    <img src="{{ asset($profile->image) }}" alt="{{ !empty($profile?->company_name) ? $profile->company_name : 'Profil Perusahaan' }}" class="img-fluid rounded-4 shadow-sm" style="max-height: 220px; object-fit: contain;">
                </div>
            @endif
            <div class="p-4 bg-mixue text-white rounded-4 shadow">
                <h3 class="fw-bold display-6">
                    "{{ !empty($profile?->tagline) ? $profile->tagline : 'Love & Ice Cream' }}"
                </h3>
                <p class="mb-0">
                    {{ !empty($profile?->company_name) ? $profile->company_name . ' — Membawa kebahagiaan lewat rasa manis yang berkualitas.' : 'Membawa kebahagiaan lewat rasa manis yang berkualitas.' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Visi Misi -->
    <div class="row g-4 text-center mt-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h4 class="fw-bold text-mixue">Visi Kami</h4>
                <p class="text-muted mb-0">
                    @if (!empty($profile?->vision))
                        {!! nl2br(e($profile->vision)) !!}
                    @else
                        Menjadi merek waralaba es krim dan teh terdepan yang paling dicintai di seluruh dunia.
                    @endif
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h4 class="fw-bold text-mixue">Misi Kami</h4>
                <p class="text-muted mb-0">
                    @if (!empty($profile?->mission))
                        {!! nl2br(e($profile->mission)) !!}
                    @else
                        Menyajikan produk es krim dan minuman lezat berkualitas tinggi dengan harga yang dapat dinikmati oleh semua orang.
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection