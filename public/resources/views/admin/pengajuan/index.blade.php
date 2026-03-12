@extends('admin.dashboard')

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
                        <div class="d-flex justify-content-start align-items-center ms-2">
                            <h2 class="mb-0 text-dark">
                                <i class="bi bi-newspaper me-2"></i>Pengajuan Artikel
                            </h2>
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
                                        <!-- Filter Kategori -->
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

                                        <!-- Filter Penulis -->
                                        <div class="col-md-3">
                                            <select class="form-select border-0 bg-light" name="penulis_id" id="penulis_id">
                                                <option value="">Semua Penulis</option>
                                                @foreach ($penulis as $p)
                                                    <option value="{{ $p->id }}"
                                                        {{ request('penulis_id') == $p->id ? 'selected' : '' }}>
                                                        {{ $p->nama_lengkap }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary px-4">
                                                    <i class="bi bi-search me-2"></i>Cari
                                                </button>
                                                <a href="{{ url()->current() }}" class="btn btn-light px-4">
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

                <div class="col-12">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">Total Artikel: {{ $articles->total() }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-0">
                                <!-- resources/views/admin/articles/index.blade.php -->
                                <!-- resources/views/admin/articles/index.blade.php -->
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center" scope="col">No</th>
                                                <th class="text-center">Judul</th>
                                                <th class="text-center">Kategori</th>
                                                <th class="text-center">Penulis</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Tanggal</th>
                                                <th class="text-center">Komentar</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider">
                                            @if ($articles->isEmpty())
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <div class="d-flex flex-column align-items-center gap-2">
                                                            <i class="bi bi-inbox fs-4 text-secondary"></i>
                                                            <p class="text-secondary mb-0">Tidak ada data yang ditemukan</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                                @forelse ($articles as $item)
                                                    <tr>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $loop->iteration + $articles->firstItem() - 1 }}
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
                                                                -
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group" role="group">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-success"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#statusModal{{ $item->id }}"
                                                                    onclick="setStatus('approved', {{ $item->id }})"
                                                                    title="Approve">
                                                                    <i class="bi bi-check-circle"></i>
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#statusModal{{ $item->id }}"
                                                                    onclick="setStatus('rejected', {{ $item->id }})"
                                                                    title="Reject">
                                                                    <i class="bi bi-x-circle"></i>
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-warning"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#statusModal{{ $item->id }}"
                                                                    onclick="setStatus('pending', {{ $item->id }})"
                                                                    title="Pending">
                                                                    <i class="bi bi-hourglass-split"></i>
                                                                </button>
                                                                <a href="/admin/pengajuan/detail/{{ $item->slug }}"
                                                                    class="btn btn-sm btn-outline-info"
                                                                    title="Detail Article">
                                                                    <i class="bi bi-blockquote-right"></i>
                                                                </a>
                                                            </div>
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
                                                    <!-- Modal untuk Ubah Status dan Komentar -->
                                                    <div class="modal fade" id="statusModal{{ $item->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="statusModalLabel{{ $item->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <form action="/admin/pengajuan/review/{{ $item->id }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')                                                                
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="statusModalLabel{{ $item->id }}">Ubah
                                                                            Status: {{ $item->title }}</h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label for="status{{ $item->id }}"
                                                                                class="form-label">Status</label>
                                                                            <select class="form-select"
                                                                                id="status{{ $item->id }}"
                                                                                name="status" required>
                                                                                <option value="approved">Approved</option>
                                                                                <option value="rejected">Rejected</option>
                                                                                <option value="pending">Pending</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label for="comment{{ $item->id }}"
                                                                                class="form-label">Komentar
                                                                                (opsional)</label>
                                                                            <textarea class="form-control" id="comment{{ $item->id }}" name="comment" rows="4"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Batal</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary">Simpan</button>
                                                                    </div>
                                                                </form>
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
                                        {{ $articles->links('vendor.pagination.bootstrap-5') }}
                                    </div>
                                </div>

                                <script>
                                    function setStatus(status, articleId) {
                                        document.getElementById('status' + articleId).value = status;
                                    }
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
