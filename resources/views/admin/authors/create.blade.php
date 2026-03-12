@extends('admin.dashboard')
@section('title', 'Tambah Penulis')
@section('content')
    <div class="container py-4">
        <h2 class="mb-4">Tambah Penulis Baru</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/admin/authors/store" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                    value="{{ old('nama_lengkap') }}" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" value="{{ old('alamat') }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Gambar (opsional)</label>
                <input class="form-control" type="file" name="foto" accept="foto/*">
            </div>

            <div class="d-flex justify-content-between">
                <a href="/admin/authors/index" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Penulis</button>
            </div>
        </form>
    </div>
@endsection
