@extends('layout.template')
@section('content')
    <!-- Hero Section dengan Gradient -->
    <section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);">
        <div class="container">
            <!-- Header Section -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    @if ($kategori)
                        <div class="mb-3" data-aos="fade-up">
                            <span class="badge bg-primary px-4 py-2 rounded-pill fs-6 fw-normal">
                                <i class="bi bi-tag me-2"></i>{{ $kategori->name }}
                            </span>
                        </div>
                    @endif

                    @if ($artikel->isEmpty())
                        <div class="text-center py-5" data-aos="fade-up">
                            <div class="mb-4">
                                <i class="bi bi-newspaper text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <h3 class="text-muted mb-3">Belum Ada Artikel</h3>
                            <p class="text-muted">Tidak ada artikel terbaru di kategori ini.</p>
                        </div>
                    @else
                        <h1 class="display-5 fw-bold text-primary mb-3" data-aos="fade-up">Berita Terbaru</h1>
                        <p class="lead text-muted" data-aos="fade-up" data-aos-delay="100">
                            Temukan informasi terkini dan terpercaya dari kategori pilihan Anda
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
 @if (!$artikel->isEmpty())
    <section class="py-5 bg-white">
        <div class="container">
            <!-- Search Form -->
            <div class="row mb-4">
                <div class="col-12">
                    <form action="{{url()->current()}}" method="GET" class="d-flex justify-content-end">
                        <div class="input-group w-100" style="max-width: 500px;">
                            <input type="text" name="title" class="form-control" placeholder="Cari artikel..." aria-label="Search articles"value="{{request('title')}}" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search me-2"></i>Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($artikel as $article)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="card border-0 shadow-sm h-100 hover-lift">
                            <!-- Image Container -->
                            <div class="position-relative overflow-hidden" style="height: 250px;">
                                <a href="/show/{{ $article->slug }}" class="text-decoration-none">
                                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                        class="card-img-top w-100 h-100 object-fit-cover transition-transform">
                                    <div class="card-img-overlay d-flex align-items-end p-0">
                                        <div class="w-100 p-3"
                                            style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                                {{ $article->category->name }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold lh-base mb-3">
                                    <a href="/show/{{ $article->slug }}"
                                        class="text-decoration-none text-dark hover-primary">
                                        {{ $article->title }}
                                    </a>
                                </h5>

                                <!-- Meta Info -->
                                <div class="mt-auto">
                                    <div class="d-flex align-items-center text-muted small">
                                        <div class="me-4">
                                            <i class="bi bi-calendar3 me-1 text-primary"></i>
                                            {{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}
                                        </div>
                                        <div>
                                            <i class="bi bi-eye me-1 text-primary"></i>
                                            {{ number_format($article->views) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="text-center mt-3">
                    {{ $artikel->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </section>
@endif

    @if (!$kategori && $artikel->isEmpty())
        <section class="py-5 bg-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <div class="mb-4">
                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="text-muted mb-3">Kategori Tidak Ditemukan</h3>
                        <p class="text-muted">Tidak ada kategori yang ditemukan untuk halaman ini.</p>
                        <a href="/" class="btn btn-primary btn-lg rounded-pill px-4">
                            <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Back to Top Button -->
    <button class="btn btn-primary back-to-top rounded-circle shadow-lg" type="button">
        <i class="bi bi-arrow-up"></i>
    </button>

   

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 50
                });
            }

            // Back to top button functionality
            const backToTop = document.querySelector('.back-to-top');

            if (backToTop) {
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 300) {
                        backToTop.classList.add('visible');
                    } else {
                        backToTop.classList.remove('visible');
                    }
                });

                backToTop.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // Add smooth scrolling for all internal links
            document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endsection
