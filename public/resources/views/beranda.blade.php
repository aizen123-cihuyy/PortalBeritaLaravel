   @extends('layout.template')
   @section('content')

   <style>
    .popular-news {
    padding: 30px 0;
    background-color: #f8f9fa;
}

.section-title {
    position: relative;
    font-weight: 700;
    margin-bottom: 30px;
    color: #333;
    display: inline-block;
}

.section-title:after {
    content: '';
    position: absolute;
    width: 50%;
    height: 3px;
    background-color: #007bff;
    bottom: -10px;
    left: 0;
}

.popular-news-slider {
    padding-bottom: 50px;
}

.news-card {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.card-img-wrapper {
    height: 200px;
    overflow: hidden;
}

.card-img-top {
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.news-card:hover .card-img-top {
    transform: scale(1.05);
}

.card-title {
    font-weight: 700;
    margin-bottom: 15px;
    font-size: 1.2rem;
}

.card-text {
    color: #6c757d;
    margin-bottom: 20px;
}

.read-more {
    border-radius: 30px;
    padding: 8px 20px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    color: #1325eb;
}

.read-more:hover {
    transform: translateX(5px);
}

.swiper-button-next, .swiper-button-prev {
    color: #007bff;
    background-color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.swiper-button-next:after, .swiper-button-prev:after {
    font-size: 18px;
}

.swiper-pagination-bullet {
    width: 10px;
    height: 10px;
}

.swiper-pagination-bullet-active {
    background-color: #007bff;
}

@media (max-width: 768px) {
    .card-img-wrapper {
        height: 180px;
    }
    
    .card-title {
        font-size: 1.1rem;
    }
}

   </style>
       <!-- Breaking News -->
       <div class="breaking-news">
           <div class="container d-flex align-items-center">
               <div class="breaking-content">
                   Presiden mengumumkan program stimulus ekonomi baru • Bank Indonesia mempertahankan suku bunga acuan •
               </div>
           </div>
       </div>

       <!-- Main Content -->
       <main class="container py-4">
           <!-- Featured News -->
           <div class="row">
               <div class="col-lg-8 mb-4">
                   <div class="featured-news">
                       <img src="{{ asset('storage/' . $headline->image) }}" alt="{{ $headline->title }}" alt="Berita utama"
                           class="featured-img">
                       <div class="main-article-overlay"></div>
                       <div class="featured-content">
                           {{-- <span class="badge bg-danger mb-2">{{ $headline->category->name }}</span> --}}
                           <h2 class="featured-title">{{ $headline->title }}</h2>
                           <div class="featured-meta d-flex align-items-center">
                               <span class="mx-3"><i class="bi bi-calendar3 me-1"></i>
                                   {{ $headline->published_at ? \Carbon\Carbon::parse($headline->published_at)->format('d-m-Y') : '-' }}
                               </span>
                               <span><i class="bi bi-eye me-1"></i> {{ $headline->views }}</span>
                           </div>
                       </div>
                   </div>
               </div>
               <div class="col-lg-4">
                   <div class="row">
                       @foreach ($featuredArticles as $article)
                           <div class="col-lg-12 col-md-6 mb-4">
                               <div class="featured-news">
                                   <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                       class="featured-img" style="height: 200px;">
                                   <div class="main-article-overlay"></div>
                                   <div class="featured-content">
                                       {{-- <span
                                           class="badge bg-primary mb-2">{{ $article->category->name ?? 'Uncategorized' }}</span> --}}
                                       <h3 class="featured-title" style="font-size: 1.25rem;">{{ $article->title }}</h3>
                                       <div class="featured-meta">
                                           <small><i class="bi bi-calendar3 me-1"></i>
                                               {{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}
                                           </small>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       @endforeach
                   </div>
               </div>
           </div>

           <!-- Latest News -->
           <section class="mt-5">
               <h2 class="section-title">Berita Terbaru</h2>
               <div class="row">
                   @foreach ($articlesByCategory as $category)
                       @foreach ($category->articles as $article)
                           <div class="col-lg-4 col-md-6 mb-4">
                               <div class="card h-100">
                                   <div class="card-img-container">
                                       <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                           class="card-img-top">
                                   </div>
                                   <div class="card-body">
                                       <h5 class="card-title">{{ $article->title }}</h5>
                                       <p class="card-text">{{ $article->desc ?? Str::limit($article->content, 150) }}</p>
                                       <div class="d-flex justify-content-between align-items-center mt-3">
                                           <span class="meta-info">
                                               <i class="bi bi-calendar3 me-1"></i>
                                               {{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}
                                           </span>
                                           <a href="" class="read-more">
                                               Baca Selengkapnya <i class="bi bi-arrow-right-short"></i>
                                           </a>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       @endforeach
                   @endforeach
               </div>
           </section>

           <section class="popular-news mt-5">
            <div class="container">
                <h2 class="section-title mb-4">Berita Terpopuler</h2>                
                <div class="swiper popular-news-slider">
                    <div class="swiper-wrapper">
                        @foreach ($popularArticles as $article)
                        <div class="swiper-slide mb-4">
                                <div class="card h-100 news-card">
                                    <div class="card-img-wrapper">
                                        <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="{{ $article->title }}">
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $article->title }}</h5>
                                        <p class="card-text">{{ Str::limit($article->content, 100) }}</p>
                                        <span class="meta-info">
                                            <i class="bi bi-eye me-1"></i>
                                            {{ $article->views }} views
                                        </span>
                                        <a href="" class="btn read-more">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Navigation buttons -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>                

       </main>

       <script>
        document.addEventListener('DOMContentLoaded', function() {
    const popularNewsSlider = new Swiper('.popular-news-slider', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
            },
            992: {
                slidesPerView: 3,
            }
        }
    });
});

       </script>
   @endsection
