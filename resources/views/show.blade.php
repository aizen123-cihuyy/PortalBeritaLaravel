@extends('layout.template')
@section('content')
    <style>
        /* Modern styling */
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --text-color: #1f2937;
            --light-bg: #f3f4f6;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-color);
            background-color: #f8fafc;
        }

        /* Breadcrumb styling */
        .breadcrumb {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb-item a:hover {
            color: var(--secondary-color);
        }

        /* Card styling */
        .card {
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-img-top img {
            border-radius: 15px 15px 0 0;
            object-fit: cover;
            height: 550PX;
            width: 100%;
        }

        .no-image-placeholder {
            height: 400px ;
            background: var(--light-bg);
            border-radius: 15px 15px 0 0;
        }

        /* Meta information styling */
        .meta-info span {
            margin-right: 20px;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .meta-info i {
            margin-right: 5px;
            color: var(--primary-color);
        }

        /* Content styling */
        .article-content {
            line-height: 1.8;
        }

        .lead {
            color: #4b5563;
            font-size: 1.2rem;
        }

        /* Button styling */
        .btn {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .button-edit {
            background-color: #f59e0b;
            border: none;
            color: white;
        }

        .button-edit:hover {
            background-color: #d97706;
        }

        .button-delete {
            background-color: #ef4444;
            border: none;
        }

        .button-delete:hover {
            background-color: #dc2626;
        }

        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: var(--primary-color);
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .back-to-top.visible {
            opacity: 1;
        }

        .back-to-top:hover {
            background-color: var(--secondary-color);
            transform: translateY(-3px);
        }

        /* Loading animation */
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }
    </style>

    <body>
        <div class="container py-5">
          <div class="row justify-content-start">
                  <div class="col-12 col-md-12">
                    <!-- Article Card -->
                    <div class="card border-0 shadow-sm">
                        <!-- Featured Image -->
                        @if ($article->image)
                            <div class="card-img-top">
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                    class="img-fluid">
                            </div>
                        @else
                            <div class="no-image-placeholder d-flex align-items-center justify-content-center">
                                <span class="text-muted">No image available</span>
                            </div>
                        @endif

                        <div class="card-body">
                            <!-- Article Header -->
                            <h1 class="card-title mb-4">{{ $article->title }}</h1>

                            <!-- Meta Information -->
                            <div class="meta-info d-flex flex-wrap mb-4">
                                <span>
                                    <i class="bi bi-folder-fill"></i>
                                    {{ $article->category->name }}
                                </span>
                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d-m-Y') : '-' }}
                                </span>
                                <span>
                                    <i class="bi bi-eye-fill"></i>
                                    {{ number_format($article->views) }} views
                                </span>
                                <span>
                                    <i class="bi bi-person-fill"></i>
                                    {{ $article->penulis->nama_lengkap }}
                                </span>
                            </div>

                            <!-- Article Content -->
                            <div class="article-content mb-5">
                                <p class="lead mb-4">  {!! $article->desc !!}</p>
                                <div class="content">
                                    {!! $article->content !!}
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
        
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
    @endsection
