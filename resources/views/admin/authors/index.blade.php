@extends('admin.dashboard')
@section('title', 'Authors')

<style>
    .custom-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
    }

    .custom-input {
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }

    .custom-input:focus {
        box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
    }


    .custom-table {
        border: none;
    }

    .custom-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        padding: 15px;
        border: none;
    }

    .custom-table td {
        padding: 12px 15px;
        vertical-align: middle;
        border: none;
        border-bottom: 1px solid #f0f0f0;
    }

    .custom-table tr:hover {
        background-color: #f8f9fa;
    }

    .author-img {
        width: 45px;
        height: 45px;
        border-radius: 8px;
        object-fit: cover;
    }

    .page-header {
        margin-bottom: 2rem;
    }

    .search-section {
        margin-bottom: 2rem;
    }
</style>

@section('content')
    <div class="container-fluid px-4">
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
        <!-- Header Section -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0 text-dark fw-semibold">
                    <i class="bi bi-people-fill me-2 text-primary"></i>Data Penulis
                </h2>
                <a href="/admin/authors/create" class="btn btn-primary custom-btn d-flex align-items-center">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Penulis
                </a>
            </div>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <div class="custom-card">
                <div class="card-body p-4">
                    <form action="{{ url()->current() }}" method="GET">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-9">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control custom-input border-0 bg-light" name="search"
                                        id="search" placeholder="Cari Penulis..." value="{{ request('search') }}">
                                    <!-- Menggunakan 'search' -->
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary custom-btn flex-grow-1">
                                        <i class="bi bi-search me-2"></i>Cari
                                    </button>
                                    <a href="{{ url()->current() }}" class="btn btn-light custom-btn">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="custom-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="60">No</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Alamat</th>
                                <th class="text-center">Foto</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penulis as $author)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $author->username }}</td>
                                    <td>{{ $author->nama_lengkap }}</td>
                                    <td>{{ $author->alamat }}</td>
                                    <td class="text-center">
                                        @if ($author->foto)
                                            <img src="{{ asset('storage/' . $author->foto) }}" alt="Foto Penulis"
                                                class="author-img">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{-- <div class="btn-group" role="group"> --}}
                                        <a href="/admin/authors/detail/{{ $author->slug }}"
                                            class="btn btn-outline-success btn-sm"  data-toggle="tooltip" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/admin/authors/edit/{{ $author->slug }}"
                                            class="btn btn-sm btn-outline-warning"  data-toggle="tooltip" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <a href="/admin/authors/resetpassword/{{ $author->slug }}"
                                            class="btn btn-sm btn-outline-info" title="Reset Password"
                                            data-toggle="tooltip"><i class="bi bi-key-fill"></i></a>

                                        <form action="/admin/authors/delete/{{ $author->slug }}" method="post"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"  data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Hapus"
                                                onclick="return confirm('Yakin ingin menghapus penulis ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        {{-- </div> --}}
                                    </td>
                                </tr>
                            @endforeach
                            @if ($penulis->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <span class="text-muted">Tidak ada data penulis</span>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
                <div class="p-4 border-top">
                    {{ $penulis->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
