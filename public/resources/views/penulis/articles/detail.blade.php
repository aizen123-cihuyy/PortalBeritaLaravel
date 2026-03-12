@extends('penulis.layout.templatepenulis')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            color: #1f2937;
        }

        .breadcrumb {
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(229, 231, 235, 0.5);
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb-item a:hover {
            color: var(--secondary-color);
        }

        .card {
            border-radius: 16px;
            background: white;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card-img-top img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 16px 16px 0 0;
        }

        .no-image-placeholder {
            height: 400px;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            border-radius: 16px 16px 0 0;
        }

        .card-body {
            padding: 2.5rem !important;
        }

        .card-title {
            font-size: 2.25rem;
            color: #111827;
            line-height: 1.2;
        }

        .meta-info span {
            font-size: 0.95rem;
            padding: 0.5rem 1rem;
            background: #f3f4f6;
            border-radius: 20px;
            margin-right: 1rem;
            margin-bottom: 0.5rem;
            display: inline-flex;
            align-items: center;
        }

        .meta-info i {
            margin-right: 0.5rem;
            color: var(--primary-color);
        }

        .article-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #4b5563;
        }

        .article-content .lead {
            font-size: 1.25rem;
            color: #6b7280;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 20px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-size: 1rem;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
            font-size: 1rem;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem !important;
            }

            .card-title {
                font-size: 1.75rem;
            }
        }
    </style>
    </head>

    <body>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb p-3">
                            <li class="breadcrumb-item"><a href="/penulis/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="/penulis/articles">Articles</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($article->title, 100) }}
                            </li>
                        </ol>
                    </nav>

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
                                <p class="lead mb-4">{{ $article->desc }}</p>
                                <div class="content">
                                    {!! $article->content !!}
                                </div>
                            </div>

                            <!-- Admin Actions -->
                            <div class="d-flex flex-wrap gap-3">
                                <a href="/penulis/articles/edit/{{ $article->slug }}"
                                    class="btn btn-warning btn-sm button-edit" title="Edit Article">
                                    <i class="bi bi-pencil-square me-2"></i>Edit Article
                                </a>
                                <form action="/penulis/articles/delete/{{ $article->slug }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this article?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm button-delete" title="Delete Article">
                                        <i class="bi bi-trash-fill me-2"></i>Delete Article
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- resources/views/author/articles/index.blade.php -->
                   
                </div>
            </div>
        </div>
    @endsection
