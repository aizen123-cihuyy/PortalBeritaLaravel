@extends('layout.template')
@section('content')

    <style>
        .news-hero-section {
            min-height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                url('{{ asset('Assets/img/bg2lbh.jpg') }}') center/cover no-repeat;
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            position: relative;
            overflow: hidden;
            padding: 120px 0 60px;
        }
    </style>
    <!-- Hero Section -->
    <section class="news-hero-section d-flex align-items-center">
        <!-- Animated background elements -->
        <div class="animated-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>

        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-start" data-aos="fade-right" data-aos-duration="1000">
                    <!-- Category badge -->
                    <span class="badge bg-white text-primary mb-3 fw-normal px-3 py-2 rounded-pill">
                        <i class="fas fa-bolt me-1"></i> Breaking News
                    </span>

                    <!-- Main headline -->
                    <h1 class="display-4 fw-bold mb-4 text-white">
                        Berita terkini <span class="highlight text-primary">yang perlu Anda ketahui</span> secara real-time
                    </h1>

                    <!-- Subheadline -->
                    <p class="lead mb-4 text-white">
                        Dapatkan informasi terpercaya dan terupdate langsung dari sumber terpercaya kami.
                    </p>

                    <!-- CTA buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
                        <a href="#latest-news" class="btn btn-primary btn-lg">
                            <i class="fas fa-newspaper me-2"></i>
                            <span>Berita Terbaru</span>
                        </a>
                        <a href="#subscribe" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-bell me-2"></i>
                            <span>Berlangganan</span>
                        </a>
                    </div>

                    <!-- Trust indicators -->
                    <div class="news-stats mt-5">
                        <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-4">
                            <div class="stat-item d-flex align-items-center">
                                <div class="icon-circle bg-white text-primary">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <span class="text-white">Terupdate 24/7</span>
                            </div>
                            <div class="stat-item d-flex align-items-center">
                                <div class="icon-circle bg-white text-primary">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <span class="text-white">Terverifikasi</span>
                            </div>
                            <div class="stat-item d-flex align-items-center">
                                <div class="icon-circle bg-white text-primary">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <span class="text-white">Jangkauan Global</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Modern scrolling indicator -->
        <div class="scroll-indicator position-absolute bottom-0">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <div class="arrow-scroll">
                <span>Scroll untuk berita lainnya</span>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-heading mb-4" data-aos="fade-up">Berita Terbaru</h2>

            <!-- Tampilkan nama kategori -->
            @if ($category)
                <div class="mb-5" data-aos="fade-up">
                    <h3 class="mb-4">{{ $category->name }}</h3>
                    <div class="row">
                        <!-- Loop artikel dari $perdata -->
                        @foreach ($articles as $article)
                            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up"
                                data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="featured-news">
                                    <a href="/show/{{ $article->slug }}">
                                        <div class="featured-img-container" style="height: 330px;">
                                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                                class="featured-img">
                                            <div class="article-overlay"></div>
                                    </a>
                                </div>
                                <div class="featured-content">
                                    <span class="category-badge">{{ $article->category->name }}</span>
                                    <h3 class="featured-title">{{ $article->title }}</h3>
                                    <div class="featured-meta">
                                        <span class="me-3">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}
                                        </span>
                                        <span>
                                            <i class="bi bi-eye me-1"></i>{{ $article->views }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                    </div>
            @endforeach
        </div>
        <!-- Link ke semua artikel di kategori -->
        <div class="text-center mt-3">
            {{ $articles->links('vendor.pagination.bootstrap-5') }}
        </div>
    @else
        <p>Tidak ada kategori ditemukan.</p>
        @endif

        <!-- Penanganan jika tidak ada artikel -->
        @if ($articles->isEmpty())
            <p>Tidak ada artikel terbaru di kategori ini.</p>
        @endif
        </div>
    </section>

    <div class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </div>

    <script>
        // Back to top button functionality
        const backToTop = document.querySelector('.back-to-top');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init();
        });
    </script>
@endsection
