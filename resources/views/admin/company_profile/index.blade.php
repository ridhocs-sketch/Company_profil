@extends('admin.template')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 py-3">
        <h3>Profil Perusahaan</h3>
        @if ($profile)
            <form action="{{ route('admin.company-profile.destroy', $profile->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus profil perusahaan ini?')">
                    Hapus Profil
                </button>
            </form>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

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
            <form action="{{ $profile ? route('admin.company-profile.update', $profile->id) : route('admin.company-profile.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($profile)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="company_name" class="form-label">Nama Perusahaan / Brand</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name', $profile->company_name ?? '') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tagline" class="form-label">Tagline / Slogan</label>
                        <input type="text" class="form-control" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline ?? '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profile->email ?? '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Telepon / WhatsApp</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $profile->phone ?? '') }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control" id="address" name="address" rows="2">{{ old('address', $profile->address ?? '') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="vision" class="form-label">Visi</label>
                        <textarea class="form-control" id="vision" name="vision" rows="3">{{ old('vision', $profile->vision ?? '') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="mission" class="form-label">Misi</label>
                        <textarea class="form-control" id="mission" name="mission" rows="3">{{ old('mission', $profile->mission ?? '') }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Deskripsi / Tentang Perusahaan</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $profile->description ?? '') }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="image" class="form-label">Logo / Gambar Profil</label>
                        <input type="file" class="form-control" id="image" name="image">
                        @if ($profile && $profile->image)
                            <div class="mt-2">
                                <img src="{{ asset($profile->image) }}" alt="{{ $profile->company_name }}" class="img-thumbnail" style="max-width: 140px;">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            {{ $profile ? 'Simpan Perubahan' : 'Simpan Profil' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection