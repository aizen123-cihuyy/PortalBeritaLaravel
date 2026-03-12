@extends('penulis.layout.templatepenulis')

@section('content')

    <style>
        .table>tbody>tr>* {
            vertical-align: middle;
        }
    </style>

    <div class="container-fluid py-4">

        <div class="row justify-content-center">
            <div class="col-12">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">

                            <div>
                                <h5 class="mb-0">Silakan periksa kesalahan berikut ini:</h5>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <div>
                                <h5 class="mb-0">Berhasil!</h5>
                                <p class="mb-0 mt-2">{{ session('success') }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif


                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center ms-2">
                            <h2 class="mb-0 text-dark">
                                <i class="bi bi-newspaper me-2"></i>Data artikel
                            </h2>
                            <a href="/penulis/articles/create" class="btn btn-primary d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Tambah artikel">
                                <i class="bi bi-plus-lg me-2"></i>
                                Tambah artikel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Search & Filter Section -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="row g-4 align-items-center">
                                        <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0">
                                                    <i class="bi bi-search"></i>
                                                </span>
                                                <input type="text" class="form-control border-0 bg-light" name="title"
                                                    id="title" placeholder="Cari Judul Artikel..."
                                                    value="{{ request('title') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select border-0 bg-light" name="category_id"
                                                id="category_id">
                                                <option value="">Semua Kategori</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <select name="status" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option value="pending"
                                                    {{ request('status') == 'pending' ? 'selected' : '' }}>
                                                    Pending</option>
                                                <option value="published"
                                                    {{ request('status') == 'published' ? 'selected' : '' }}>published
                                                </option>
                                                <option value="rejected"
                                                    {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary px-4">
                                                    <i class="bi bi-search me-2"></i>Cari
                                                </button>
                                                <a href="{{ url()->current() }}" class="btn btn-light px-4" data-bs-toggle="tooltip" data-bs-placement="top" title="Reset">
                                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">Total Artikel: {{ $article->total() }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <!-- resources/views/penulis/articles/index.blade.php -->
                                    <table class="table table-hover mb-0 table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center" scope="col">No</th>
                                                <th class="text-center">Judul</th>
                                                <th class="text-center">Kategori</th>
                                                <th class="text-center">Penulis</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Tanggal</th>
                                                <th class="text-center">Komentar</th> <!-- Kolom baru -->
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider">
                                            @if ($article->isEmpty())
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <div class="d-flex flex-column align-items-center gap-2">
                                                            <i class="bi bi-inbox fs-4 text-secondary"></i>
                                                            <p class="text-secondary mb-0">Tidak ada data yang ditemukan</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                                @forelse ($article as $item)
                                                    <tr>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $loop->iteration + $article->firstItem() - 1 }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">{{ $item->title }}</td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $item->category->name ?? '-' }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $item->penulis->nama_lengkap ?? 'Unknown' }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ ucfirst($item->status) }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $item->created_at->format('d F Y') }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            @if ($item->comments->count() > 0)
                                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                                    data-bs-target="#commentModal{{ $item->id }}">
                                                                    Lihat Komentar ({{ $item->comments->count() }})
                                                                </button>
                                                            @else
                                                                Belum ada komentar
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="/penulis/articles/detail/{{ $item->slug }}"
                                                                class="btn btn-sm btn-outline-success"
                                                                data-bs-toggle="tooltip"
                                                                title="Detail Article"
                                                                >
                                                                <i class="bi bi-blockquote-right"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <!-- Modal untuk Komentar -->
                                                    <div class="modal fade" id="commentModal{{ $item->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="commentModalLabel{{ $item->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="commentModalLabel{{ $item->id }}">Komentar
                                                                        untuk: {{ $item->title }}</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    @forelse ($item->comments as $comment)
                                                                        <p>
                                                                            <strong>{{ $comment->admin->nama_lengkap ?? 'Admin' }}</strong>
                                                                            ({{ $comment->created_at->format('d M Y H:i') }})
                                                                            :
                                                                            {{ $comment->comment }}
                                                                        </p>
                                                                    @empty
                                                                        <p>Tidak ada komentar.</p>
                                                                    @endforelse
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Tutup</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center">Tidak ada artikel ditemukan
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            @endif
                                        </tbody>
                                    </table>
                                    <div class="px-3 py-2">
                                        {{ $article->links('vendor.pagination.bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
