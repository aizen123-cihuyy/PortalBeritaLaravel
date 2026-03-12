@extends('layout.template')
@section('content')

    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #052c65;
            --accent-color: #6ea8fe;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
            color: #333;
        }



        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(5, 44, 101, 0.8), rgba(5, 44, 101, 0.9)), url('https://images.unsplash.com/photo-1589391886645-d51941baf7fb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            position: relative;
        }

        .hero-pattern {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50px;
        }

        .hero-title {
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .hero-text {
            font-weight: 300;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto 2rem auto;
        }

        .card-materi {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card-materi:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .search-section {
            background-color: #f8f9fa;
            padding: 40px 0;
        }

        .download-btn {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            transition: all 0.3s ease;
        }

        .download-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .file-icon {
            font-size: 2rem;
            color: #dc3545;
        }

        .stats-section {
            background-color: #343a40;
            color: white;
            padding: 60px 0;
        }
    </style>


    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title">Edukasi Hukum Peradilan Agama</h1>
            <p class="hero-text">Memahami hukum dan prosedur yang berlaku di Peradilan Agama untuk membantu Anda
                menyelesaikan masalah hukum keluarga dan warisan dalam perspektif hukum Islam di Indonesia.</p>
            <a href="#articles" class="btn btn-primary btn-lg px-4 rounded-pill">Jelajahi Artikel</a>
        </div>
        <div class="hero-pattern">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="#ffffff" fill-opacity="1"
                    d="M0,128L48,133.3C96,139,192,149,288,149.3C384,149,480,139,576,112C672,85,768,43,864,42.7C960,43,1056,85,1152,117.3C1248,149,1344,171,1392,181.3L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                </path>
            </svg>
        </div>
    </section>

    <!-- Kategori Section -->
    <section class="kategori-section mt-5">
        <div class="container">
            <h2 class="text-center mb-5">Kategori Materi Hukum</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card kategori-card">
                        <div class="card-body text-center">
                            <i class="fas fa-gavel fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">Hukum Pidana</h5>
                            <p class="card-text">Pelajari dasar-dasar hukum pidana dan prosedur peradilan pidana</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card kategori-card">
                        <div class="card-body text-center">
                            <i class="fas fa-hand-holding-heart fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">Hukum Perdata</h5>
                            <p class="card-text">Pahami aspek hukum dalam hubungan antar individu dan bisnis</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card kategori-card">
                        <div class="card-body text-center">
                            <i class="fas fa-scale-balanced fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">Hak Asasi Manusia</h5>
                            <p class="card-text">Pelajari tentang hak-hak dasar manusia dan perlindungannya</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Search Section -->
    <section class="search-section mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center mb-4">Cari Materi Hukum</h2>
                    <form method="GET" action="{{ url()->current() }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" class="form-control" name="judul"
                                        placeholder="Cari berdasarkan judul..." value="{{ request('judul') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" name="tanggal_upload"
                                    value="{{ request('tanggal_upload') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
    <section id="materi" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="text-center mb-5">Materi Edukasi Hukum</h2>

                    @if ($materi->count() > 0)
                        <div class="row">
                            @foreach ($materi as $item)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card card-materi h-100">
                                        <div class="card-header bg-primary text-white">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5 class="card-title mb-0">
                                                    <i class="fas fa-file-pdf me-2"></i>
                                                    Materi Hukum
                                                </h5>
                                                <small>{{ $item->created_at->format('d M Y') }}</small>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $item->judul }}</h5>
                                            <p class="card-text">{{ Str::limit($item->deskripsi, 120) }}</p>

                                            @if ($item->nama_file)
                                                <div class="d-flex align-items-center mb-3">
                                                    <i class="fas fa-file-pdf file-icon me-2"></i>
                                                    <div>
                                                        <small class="text-muted">File tersedia untuk
                                                            diunduh</small><br>
                                                        <small class="text-muted">
                                                            Format:
                                                            {{ strtoupper(pathinfo($item->nama_file, PATHINFO_EXTENSION)) }}
                                                        </small>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <div class="d-grid gap-2">
                                                @if ($item->nama_file)
                                                    <a href="{{ asset('storage/' . $item->nama_file) }}"
                                                        class="btn btn-success download-btn">
                                                        <i class="fas fa-download me-2"></i>
                                                        Download Materi
                                                    </a>
                                                @endif
                                                <a href="{{ asset('storage/' . $item->nama_file) }}"
                                                    class="btn btn-outline-primary">
                                                    <i class="fas fa-eye me-2"></i>
                                                    Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-center">
                                    {{ $materi->appends(request()->query())->links() }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fas fa-search fa-5x text-muted mb-3"></i>
                                    <h4 class="text-muted">Tidak ada materi yang ditemukan</h4>
                                    <p class="text-muted">Coba ubah kata kunci pencarian Anda</p>
                                    {{-- <a href="{{ route('edukasi-hukum.index') }}" class="btn btn-primary"> --}}
                                    <i class="fas fa-refresh me-2"></i>
                                    Tampilkan Semua Materi
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
