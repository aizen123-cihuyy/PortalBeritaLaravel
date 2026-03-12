@extends('penulis.layout.templatepenulis')
@section('title', 'Kategori Artikel')
@section('content')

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
                    <div class="d-flex justify-content-between align-items-center mt-2 ms-3 mb-3">
                        <h2 class="mb-0 text-dark ">
                            <i class="bi bi-journal-album me-2"></i>Kateogori Artikel
                        </h2>
                        <a href="/penulis/category/create" class="btn btn-primary btn-sm mt-2" >
                            <i class="bi bi-plus-lg me-2"></i>
                            Tambah Artikel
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
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0">
                                                <i class="bi bi-search"></i>
                                            </span>
                                            <input type="text" class="form-control border-0 bg-light" name="name"
                                                id="name" placeholder="Cari Kategori..." value="{{ request('name') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary px-4"
                                                      title="Cari Artikel"
                                                    data-bs-toggle="tooltip"          
                                                      >
                                            
                                                <i class="bi bi-search me-2"></i>
                                            </button>
                                            <a href="{{ url()->current() }}" class="btn btn-light px-4">
                                                <i class="bi bi-arrow-counterclockwise me-3"></i>Reset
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
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="card-body">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">Total Kategori: {{ $categories->total() }}</h5>
                                </div>

                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 table-bordered table-striped">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-center small fw-semibold px-2 py-3" scope="col">No</th>
                                        <th class="small fw-semibold px-2 py-3" scope="col">Nama Kategori</th>
                                        <th class="small fw-semibold px-2 py-3" scope="col">Deskripsi</th>
                                        <th class="small fw-semibold px-2 py-3" scope="col">Tanggal Dibuat</th>
                                        <th class="text-center small fw-semibold px-2 py-3" scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    @if ($categories->isEmpty())
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <div class="d-flex flex-column align-items-center gap-2">
                                                    <i class="bi bi-inbox fs-4 text-secondary"></i>
                                                    <p class="text-secondary mb-0">Tidak ada data yang ditemukan</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @else
                                        @foreach ($categories as $category)
                                            <tr>
                                                <td class="text-center small px-2 py-3">
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td class="small px-2 py-3">{{ $category->name }}</td>
                                                <td class="small px-2 py-3">{!! $category->description !!}</td>
                                                
                                                <td class="small px-2 py-3">{{ $category->created_at->format('d-m-Y H:i') }}
                                                </td>
                                                <td class="text-center px-2 py-3">
                                                    <div class="btn-group">
                                                        <a href="/penulis/category/edit/{{ $category->slug }}"
                                                            class="btn btn-sm btn-outline-warning"
                                                             data-bs-toggle="tooltip"
                                                             title="Edit Kategori"
                                                            >
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <form action="/penulis/category/delete/{{ $category->slug }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-danger ms-2" 
                                                                 data-bs-toggle="tooltip"
                                                                 title="Hapus Kategori"
                                                                onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            <div class="px-3 py-2">
                                {{ $categories->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
