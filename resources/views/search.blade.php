@extends('layout.template')
@section('content')
    <div class="container py-5">
        <h2 class="display-5 mb-4 text-center" data-aos="fade-down">Hasil Pencarian: "<span
                class="text-primary">{{ $query }}</span>"</h2>

        <div class="col-12">
            <form action="{{ route('search') }}" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control" placeholder="Cari artikel..."
                    value="{{ request('q') }}">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        @if ($articles->count())
            <div class="row g-4 mt-3">
                @foreach ($articles as $article)
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <h3 class="h4 card-title">
                                    <a href="/show/{{ $article->slug }}"
                                        class="text-decoration-none text-dark hover-primary">
                                        <i class="bi bi-file-text me-2"></i>{{ $article->title }}
                                    </a>
                                </h3>
                                <div class="d-flex align-items-center text-muted small mb-3">
                                    <span class="badge bg-primary me-2">
                                        <i class="bi bi-bookmark"></i> {{ $article->category->name ?? '-' }}
                                    </span>
                                    <span><i class="bi bi-calendar me-1"></i>
                                        {{ $article->created_at->format('d M Y') }}</span>
                                </div>
                                <p class="card-text">{!! $article->desc !!}</p>
                                <a href="/show/{{ $article->slug }}" class="btn btn-outline-primary btn-sm">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-5" data-aos="fade-up">
                {{ $articles->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5" data-aos="fade-up">
                <div class="empty-state">
                    <i class="bi bi-search display-1 text-muted"></i>
                    <h3 class="mt-3">Tidak ada artikel ditemukan</h3>
                    <p class="text-muted">Coba dengan kata kunci yang berbeda</p>
                </div>
            </div>
        @endif

        <div class="mt-5 pt-5 popular-articles-section" data-aos="fade-up">
            <h3 class="popular-title d-flex align-items-center">
                <i class="bi bi-fire me-3"></i> Artikel Populer
            </h3>
            <div class="modern-list-group">
                @foreach ($popularArticles as $popular)
                    <a href="/show/{{ $popular->slug }}" class="modern-list-item">
                        <div class="article-content">
                            <div class="article-text">
                                <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                                    <h5 class="article-title">{{ $popular->title }}</h5>
                                    <span class="article-views">
                                        <i class="bi bi-eye"></i> {{ $popular->views }}
                                    </span>
                                </div>
                                <div class="article-meta">
                                    <span class="meta-item">
                                        <i class="bi bi-calendar"></i>
                                        {{ \Carbon\Carbon::parse($popular->published_at)->translatedFormat('d F Y') }}
                                    </span>
                                    <span class="meta-item">
                                        <i class="bi bi-tag"></i> {{ $popular->category->name ?? '-' }}
                                    </span>
                                </div>
                            </div>
                            <img src="{{ asset('storage/' . $popular->image) }}" alt="{{ $popular->title }}"
                                class="article-image">
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- <div class="text-center mt-3">
            {{ $articles->links('vendor.pagination.bootstrap-5') }}
        </div> --}}
    </div>
    <style>
        /* Custom CSS */
        .hover-primary:hover {
            color: #0d6efd !important;
            transition: all 0.3s ease;
        }

        .empty-state {
            max-width: 500px;
            margin: 0 auto;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }
    </style>

    <style>
        /* Modern Popular Articles Styling */
        .popular-articles-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .popular-articles-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #dc3545, #fd7e14, #ffc107);
        }

        .popular-title {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            position: relative;
            font-size: 1.5rem;
        }

        .popular-title .bi-fire {
            background: linear-gradient(45deg, #ff6b6b, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.8rem;
            animation: flicker 2s infinite alternate;
        }

        @keyframes flicker {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(1.1);
            }
        }

        .modern-list-group {
            border: none;
            gap: 1rem;
        }

        .modern-list-item {
            background: none;
            border: none;
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
        }

        /* .modern-list-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 30%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        } */

        .modern-list-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            background: none;
            color: inherit;
            text-decoration: none;
        }

        .modern-list-item:hover::before {
            transform: scaleY(1);
        }

        .article-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .modern-list-item:hover .article-title {
            color: #667eea;
        }

        .article-views {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            margin-top: 1rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: #6c757d;
            font-size: 0.875rem;
            background: #f8f9fa;
            padding: 0.4rem 0.8rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .meta-item i {
            color: #667eea;
        }

        .modern-list-item:hover .meta-item {
            background: #e9ecef;
        }

        .article-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .modern-list-item:hover .article-image {
            transform: scale(1.05);
        }

        .article-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }

        .article-text {
            flex: 1;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .popular-articles-section {
                padding: 1.5rem;
                margin: 1rem;
                border-radius: 16px;
            }

            .article-content {
                flex-direction: column;
            }

            .article-image {
                width: 100%;
                height: 120px;
                order: -1;
            }

            .article-meta {
                justify-content: space-between;
            }

            .meta-item {
                font-size: 0.8rem;
                padding: 0.3rem 0.6rem;
            }
        }

        /* Loading Animation */
        .modern-list-item {
            animation: slideUp 0.6s ease-out;
        }

        .modern-list-item:nth-child(2) {
            animation-delay: 0.1s;
        }

        .modern-list-item:nth-child(3) {
            animation-delay: 0.2s;
        }

        .modern-list-item:nth-child(4) {
            animation-delay: 0.3s;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <!-- Initialize AOS animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        });
    </script>
@endsection
