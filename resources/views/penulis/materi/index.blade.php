@extends('penulis.layout.templatepenulis')
@section('title', 'Materi')
@section('content')

    <style>
        /* Custom Table Styling */
        .table-responsive {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-bordered {
            border: none;
        }

        .table {
            margin-bottom: 0;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
            transition: all 0.2s ease;
        }

        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 12px 15px;
        }

        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: #edf2f7;
        }

        .table .badge {
            padding: 6px 10px;
            font-weight: 500;
            border-radius: 20px;
            font-size: 0.8rem;
            text-transform: uppercase;
            text-decoration: none;
        }

        .badge.bg-primary {
            background-color: #0d6efd !important;
            transition: all 0.3s ease;
        }

        .badge.bg-primary:hover {
            background-color: #0b5ed7 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 0.2rem;
            margin-right: 5px;
            transition: all 0.3s ease;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Total materi styling */
        h5 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #343a40;
        }

        /* Empty state styling */
        .text-center {
            font-style: italic;
            color: #6c757d;
            padding: 20px 0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .table thead th {
                font-size: 0.75rem;
                padding: 10px;
            }

            .table tbody td {
                padding: 10px;
                font-size: 0.9rem;
            }

            .btn-sm {
                padding: 0.2rem 0.4rem;
                font-size: 0.8rem;
            }
        }
    </style>

    <div class="container-fluid py-4">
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
                    <div class="d-flex justify-content-between align-items-center ms-2">
                        <h2 class="mb-0 text-dark">
                            <i class="bi bi-file-earmark-text me-2"></i>Data Materi
                        </h2>
                        <a href="/penulis/materi/create" class="btn btn-primary d-flex align-items-center">
                            <i class="bi bi-plus-lg me-2"></i>
                            Tambah Materi
                        </a>
                    </div>
                </div>
            </div>

            {{-- Search and Filter --}}
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form action="{{ url()->current() }}" method="GET">
                            <div class="row g-4 align-items-center">

                                {{-- Search by Judul --}}
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="text" class="form-control border-0 bg-light" name="title"
                                            id="title" placeholder="Cari Judul Materi..."
                                            value="{{ request('title') }}">
                                    </div>
                                </div>

                                {{-- Filter by Tanggal Upload --}}
                                <div class="col-md-3">
                                    <input type="date" class="form-control border-0 bg-light" name="tanggal_upload"
                                        value="{{ request('tanggal_upload') }}">
                                </div>

                                {{-- Filter by Nama File --}}
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 bg-light" name="nama_file"
                                        placeholder="Nama File..." value="{{ request('nama_file') }}">
                                </div>

                                {{-- Tombol Aksi --}}
                                <div class="col-md-3">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary px-4"
                                         data-bs-toggle="tooltip"
                                                      title="Cari Materi"
                                                      >
                                            <i class="bi bi-search me-2"></i> 
                                        </button>
                                        <a href="{{ url()->current() }}" class="btn btn-light px-4">
                                            <i class="bi bi-arrow-counterclockwise me-2"></i> Reset
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-bordered table-hover">
                <h5>Total Materi: {{ $materi->total() }}</h5>
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>File</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $item->nama_file) }}" target="_blank"
                                    class="badge bg-primary text-white">Lihat File</a>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_upload)->format('d-m-Y') }}
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="/penulis/materi/edit/{{ $item->slug }}"
                                        class="btn btn-sm btn-outline-warning" 
                                         data-bs-toggle="tooltip"
                                         title="Edit Materi"
                                         >
                                        <i class="bi bi-pencil-square" style="font-size: 1rem;"></i>
                                    </a>
                                    <form action="/penulis/materi/delete/{{ $item->slug }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger" 
                                             data-bs-toggle="tooltip"
                                             title="Hapus Materi"
                                             >
                                            <i class="bi bi-trash" style="font-size: 1rem;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada materi tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
