@extends('admin.dashboard')

@section('title', 'Admin Dashboard')

@section('content')

    <div class="dropdown"> <button class="btn btn-light dropdown-toggle" type="button" id="notifDropdown"
            data-bs-toggle="dropdown"> 🔔 Notifikasi @if ($unreadCount > 0)
                <span class="badge bg-danger">{{ $unreadCount }}</span>
                @endif </button>
        <ul class="dropdown-menu" aria-labelledby="notifDropdown">
            @forelse($notifications as $notif)
                <li class="dropdown-item {{ $notif->is_read ? '' : 'fw-bold' }}"> {{ $notif->message }} <small
                    class="text-muted d-block">{{ $notif->created_at->diffForHumans() }}</small> </li> @empty <li
                    class="dropdown-item text-muted">Tidak ada notifikasi</li>
            @endforelse
        </ul>
    </div>

    <div class="container-fluid px-4">
        <h1 class="mt-4 mb-4">Selamat datang, {{ Auth::guard('web')->user()->nama_lengkap }} </h1>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="card bg-primary text-white mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-0">{{ $articleCount }}</h3>
                                <div class="text-white-50">Total Articles</div>
                            </div>
                            <div>
                                <i class="fas fa-newspaper fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="/admin/artikel">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6">
                <div class="card bg-success text-white mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-0">{{ $categoryCount }}</h3>
                                <div class="text-white-50">Total Categories</div>
                            </div>
                            <div>
                                <i class="fas fa-folder fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="/admin/kategori">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <div class="col-xl-8">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header">
                        <i class="fas fa-chart-bar me-1"></i>
                        Articles per Category
                    </div>
                    <div class="card-body">
                        <canvas id="articlesByCategoryChart" width="100%" height="80"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header">
                        <i class="fas fa-chart-pie me-1"></i>
                        Category Distribution
                    </div>
                    <div class="card-body">
                        <canvas id="categoryPieChart" width="100%" height="80"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Articles Table -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Recent Articles
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="recentArticlesTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Published Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topArticles->take(5) as $article)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($article->image)
                                                <img src="{{ asset('storage/' . $article->image) }}"
                                                    alt="{{ $article->title }}" class="img-thumbnail me-2"
                                                    style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light me-2"
                                                    style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>{{ $article->title }}</div>
                                        </div>
                                    </td>                                    
                                    <td>
                                        @if ($article->status == 'published')
                                            <span class="badge bg-success">Published</span>
                                        @elseif ($article->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif ($article->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $article->views }}</td>
                                    <td>
                                        {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d-m-Y') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <a href="/admin/artikel" class="btn btn-primary">View All Articles</a>
                </div>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <i class="fas fa-folder me-1"></i>
                Categories
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="categoriesTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Total Artikel</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $articleCountByCategory[$category->name] ?? 0 }}</td>
                                    <td>{{ Str::limit($category->description, 100) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <a href="/admin/kategori" class="btn btn-success">Manage Categories</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Penulis Per Artikel --}}
    <div class="col-md-6 ms-3 shadow-sm">
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <i class="fas fa-users me-1"></i>
                Penulis Per Artikel

            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="authorsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Total Artikel</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($penulis as $penuli)
                                <tr>
                                    <td>{{ $penuli->nama_lengkap }}</td>
                                    <td>{{ $articleCountByPenulis[$penuli->nama_lengkap] ?? 0 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="text-end mt-3">
                        <a href="/admin/author/index" class="btn btn-primary">Manage Penulis</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <style>
        .card {
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
        }

        .btn {
            border-radius: 5px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }

        .img-thumbnail {
            border-radius: 5px;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Animation for cards */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .card:nth-child(3) {
            animation-delay: 0.2s;
        }

        .card:nth-child(4) {
            animation-delay: 0.3s;
        }
    </style>

    

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data for Articles by Category Chart
            const categoryLabels = {!! json_encode(array_keys($articleCountByCategory)) !!};
            const articleCounts = {!! json_encode(array_values($articleCountByCategory)) !!};

            // Bar Chart - Articles by Category
            const barCtx = document.getElementById('articlesByCategoryChart');
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        label: 'Number of Articles',
                        data: articleCounts,
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // Pie Chart - Category Distribution
            const pieCtx = document.getElementById('categoryPieChart');
            new Chart(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: articleCounts,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)',
                            'rgba(255, 159, 64, 0.7)',
                            'rgba(199, 199, 199, 0.7)',
                            'rgba(83, 102, 255, 0.7)',
                            'rgba(40, 159, 64, 0.7)',
                            'rgba(210, 199, 199, 0.7)',
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(199, 199, 199, 1)',
                            'rgba(83, 102, 255, 1)',
                            'rgba(40, 159, 64, 1)',
                            'rgba(210, 199, 199, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        }
                    }
                }
            });

            // Initialize DataTables
            $('#recentArticlesTable').DataTable({
                paging: false,
                searching: false,
                info: false
            });

            $('#categoriesTable').DataTable({
                paging: false,
                searching: false,
                info: false
            });
        });
    </script>
@endsection
