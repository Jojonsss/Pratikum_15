@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Tag</h1>

        <a href="{{ route('tags.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-light">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-plus mr-2"></i> Form Tambah Tag
            </h6>
        </div>

        <div class="card-body">
            <form action="{{ route('tags.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="font-weight-bold text-dark">Nama Tag</label>
                    <input type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Politik, Teknologi, Olahraga"
                        required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>

                <a href="{{ route('tags.index') }}" class="btn btn-secondary shadow-sm">
                    Batal
                </a>
            </form>
        </div>
    </div>

</div>
@endsection