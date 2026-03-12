@extends('penulis.layout.templatepenulis')
@section('title', 'Edit Materi')
@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <h5>Edit Materi</h5>
                <form action="/penulis/materi/update/{{ $materi->slug }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="judul" name="judul"
                            value="{{ old('judul', $materi->judul) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" id="deskripsi" name="deskripsi"
                            value="{{ old('deskripsi', $materi->deskripsi) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_file" class="form-label">File (PDF, Word, PPT)</label>
                        <input class="form-control" type="file" name="nama_file">
                        @if ($materi->nama_file)
                            <small>File saat ini: <a href="{{ asset('storage/' . $materi->nama_file) }}"
                                    target="_blank">Lihat File</a></small>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('penulis.materi.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Perbarui Materi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
