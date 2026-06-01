@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Profil Penulis</h1>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">

        <div class="col-md-8">
            <div class="card shadow mb-4">

                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-id-card mr-2"></i> Kelola Profil Saya
                    </h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="name" class="font-weight-bold text-dark">
                                Nama Penulis / Editor
                            </label>
                            <input type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="font-weight-bold text-dark">
                                Email Login
                            </label>
                            <input type="email"
                                class="form-control text-muted bg-light"
                                id="email"
                                value="{{ $user->email }}"
                                disabled>

                            <small class="text-danger">
                                * Email login tidak dapat diganti.
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="font-weight-bold text-dark">
                                Nomor Telepon / HP
                            </label>
                            <input type="text"
                                class="form-control @error('phone') is-invalid @enderror"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $user->profile->phone ?? '') }}"
                                placeholder="Contoh: 08123456789">

                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="bio" class="font-weight-bold text-dark">
                                Biografi Ringkas
                            </label>
                            <textarea class="form-control @error('bio') is-invalid @enderror"
                                id="bio"
                                name="bio"
                                rows="5"
                                placeholder="Tulis biografi singkat sebagai penulis berita...">{{ old('bio', $user->profile->bio ?? '') }}</textarea>

                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <button type="submit" class="btn btn-primary shadow-sm">
                            <i class="fas fa-save mr-1"></i> Perbarui Profil
                        </button>

                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary shadow-sm">
                            Batal
                        </a>
                    </form>
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">

                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user mr-2"></i> Preview Profil
                    </h6>
                </div>

                <div class="card-body text-center">
                    <img src="{{ asset('sbadmin2/img/undraw_profile.svg') }}"
                        class="img-profile rounded-circle mb-3"
                        style="width: 120px; height: 120px;"
                        alt="Profil">

                    <h5 class="font-weight-bold text-dark">
                        {{ $user->name }}
                    </h5>

                    <p class="text-muted mb-1">
                        {{ $user->email }}
                    </p>

                    <p class="text-muted mb-1">
                        {{ $user->profile->phone ?? 'Nomor HP belum diisi' }}
                    </p>

                    <hr>

                    <p class="text-muted font-italic">
                        {{ $user->profile->bio ?? 'Bio profil belum diisi.' }}
                    </p>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection