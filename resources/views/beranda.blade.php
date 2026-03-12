@extends('layout.template')
@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-image-container">
            <img src="{{ asset('storage/' . $headline->image) }}" alt="{{ $headline->title }}" class="hero-background">
            <div class="hero-overlay"></div>
        </div>
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="hero-content">
                        <h1 class="hero-title">{{ $headline->title }}</h1>
                        <p class="hero-excerpt">{{ Str::limit($headline->excerpt ?? $headline->content, 150) }}</p>
                        <a href="/show/{{ $headline->slug }}" class="hero-btn">
                            <span>Baca Selengkapnya</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Articles Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-heading mb-4" data-aos="fade-up">Artikel Pilihan</h2>
            <div class="row">
                @foreach ($featuredArticles as $article)
                    <div class="col-lg-6 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="featured-news">
                            <div class="featured-img-container" style="height: 300px;">
                                <a href="/show/{{ $article->slug }}">
                                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                        class="featured-img">
                                    <div class="article-overlay"></div>
                                </a>
                            </div>
                            <div class="featured-content">
                                <span class="category-badge">{{ $article->category->name ?? 'Uncategorized' }}</span>
                                <h3 class="featured-title">{{ $article->title }}</h3>
                                <div class="featured-meta">
                                    <span class="me-3"><i
                                            class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}</span>
                                    <span><i class="bi bi-eye me-1"></i>{{ $article->views }} views</span>
                                    {{-- <a href="/show/{{ $article->slug }}" class="hero-btn btn-sm">Baca Selengkapnya <i
                                            class="bi bi-arrow-right ms-2"></i></a> --}}

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Articles By Category Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-heading mb-4" data-aos="fade-up">Berita Terbaru</h2>

            @foreach ($articlesByCategory as $category)
                @if (count($category->articles) > 0)
                    <div class="mb-5" data-aos="fade-up">
                        <h3 class="mb-4">{{ $category->name }}</h3>
                        <div class="row">
                            @foreach ($category->articles->take(3) as $article)
                                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up"
                                    data-aos-delay="{{ $loop->index * 100 }}">
                                    <div class="featured-news">
                                        <div class="featured-img-container" style="height: 220px;">
                                            <img src="{{ asset('storage/' . $article->image) }}"
                                                alt="{{ $article->title }}" class="featured-img">
                                            <div class="article-overlay"></div>
                                        </div>
                                        <div class="featured-content">
                                            <span class="category-badge">{{ $category->name }}</span>
                                            <h3 class="featured-title">{{ $article->title }}</h3>
                                            <div class="featured-meta">
                                                <span class="me-3"><i
                                                        class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}</span>
                                                <span><i class="bi bi-eye me-1"></i>{{ $article->views }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ url('/halaman/' . $category->slug) }}" class="btn btn-outline-primary rounded-pill">Lihat Semua Artikel
                                {{ $category->name }} <i class="bi bi-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>


    <!-- Popular Articles Section -->
    <section class="popular-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="section-heading" data-aos="fade-up">Artikel Populer</h2>

                    @foreach ($popularArticles as $article)
                        <div class="popular-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="popular-img-container">
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                    class="popular-img">
                            </div>
                            <div class="popular-content">
                                <span class="category-badge">{{ $article->category->name ?? 'Uncategorized' }}</span>
                                <h3 class="popular-title">{{ $article->title }}</h3>
                                <div class="popular-meta">
                                    <span><i class="bi bi-calendar3"></i>
                                        {{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}</span>
                                    <span><i class="bi bi-eye"></i> {{ $article->views }} views</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-lg-4 mt-4">
                    <div class="bg-white p-4 rounded-3 shadow-sm mb-4 mt-5" data-aos="fade-up">
                        <h4 class="mb-4">Kategori</h4>
                        <ul class="list-group list-group-flush">
                            @foreach ($categories as $category)
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center bg-transparent border-bottom">
                                    <a href="{{ url('/halaman/' . $category->slug) }}"
                                        class="text-decoration-none text-dark fw-medium">{{ $category->name }}</a>
                                    <span class="badge bg-primary rounded-pill">{{ $category->articles->count() }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-white p-4 rounded-3 shadow-sm" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="mb-4">Cari Artikel</h4>
                        <div class="input-group">
                            <form action="{{ route('search') }}" method="GET" class="d-flex" style="width: 100%">
                                <input type="text" name="q" class="form-control" placeholder="Cari artikel..."
                                    value="{{ request('q') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Authors Section -->
    <section class="authors-section">
        <div class="container">
            <h2 class="section-heading mb-4" data-aos="fade-up">Tim Penulis Kami</h2>
            <div class="row">
                @foreach ($penulis as $author)
                    <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="author-card">
                            <img src="{{ $author->foto ? asset('storage/' . $author->foto) : asset('images/default-avatar.png') }}"
                                alt="{{ $author->name }}" class="author-img">
                            <h4 class="author-name">{{ $author->username }}</h4>
                            <p class="author-role">{{ $author->position ?? 'Penulis' }}</p>
                            <p class="author-bio">{{ Str::limit($author->bio, 100) }}</p>
                            <div class="social-icons">
                                @if ($author->twitter)
                                    <a href="{{ $author->twitter }}" class="social-link"><i
                                            class="bi bi-twitter"></i></a>
                                @endif
                                @if ($author->facebook)
                                    <a href="{{ $author->facebook }}" class="social-link"><i
                                            class="bi bi-facebook"></i></a>
                                @endif
                                @if ($author->instagram)
                                    <a href="{{ $author->instagram }}" class="social-link"><i
                                            class="bi bi-instagram"></i></a>
                                @endif
                                @if ($author->linkedin)
                                    <a href="{{ $author->linkedin }}" class="social-link"><i
                                            class="bi bi-linkedin"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- Back to Top Button -->
    <div class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </div>
    </body>
@endsection
