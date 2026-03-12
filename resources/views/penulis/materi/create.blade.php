@extends('penulis.layout.templatepenulis')
@section('title', 'Tambah Materi')
@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row mb-4">
                    <h5>Tambah Materi</h5>
                    <form action="/penulis/materi/store" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="judul" name="judul"
                                value="{{ old('judul') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <input type="text" class="form-control" id="deskripsi" name="deskripsi"
                                value="{{ old('deskripsi') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama_file" class="form-label">File (PDF, Word, PPT)</label>
                            <input class="form-control" type="file" name="nama_file" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('penulis.materi.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Materi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
