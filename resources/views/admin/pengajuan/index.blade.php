@extends('admin.dashboard')

@section('content')

    {{-- <style>
        /* Custom CSS untuk tbody */
        .styled-tbody {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }

        .styled-tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #e9ecef;
        }

        .styled-tbody tr:hover {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .styled-tbody td {
            padding: 15px 12px;
            vertical-align: middle;
            position: relative;
        }

        .styled-tbody .fw-semi-bold {
            font-weight: 600;
            color: #495057;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .styled-tbody .btn {
            border-radius: 25px;
            padding: 8px 16px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .styled-tbody .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .styled-tbody .btn-info {
            background: linear-gradient(135deg, #17a2b8, #20c997);
            border: none;
            color: white;
        }

        .styled-tbody .btn-outline-primary {
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(102, 16, 242, 0.1));
            border: 2px solid #0d6efd;
            color: #0d6efd;
        }

        .styled-tbody .btn-outline-primary:hover {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            border-color: #6610f2;
            color: white;
        }

        .styled-tbody .btn-outline-success {
            background: linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(32, 201, 151, 0.1));
            border: 2px solid #198754;
            color: #198754;
        }

        .styled-tbody .btn-outline-success:hover {
            background: linear-gradient(135deg, #198754, #20c997);
            border-color: #20c997;
            color: white;
        }

        .styled-tbody .d-flex {
            gap: 8px;
            justify-content: center;
            align-items: center;
        }

        /* Status styling */
        .styled-tbody td:nth-child(5) {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 12px;
            border-radius: 15px;
            background: linear-gradient(135deg, #e8f5e8, #f0f8f0);
            color: #198754;
            text-align: center;
            border: 1px solid #d1e7dd;
        }

        /* Empty state styling */
        .styled-tbody .text-secondary {
            color: #6c757d !important;
            font-style: italic;
        }

        .styled-tbody .bi-inbox {
            opacity: 0.7;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 0.7;
                transform: translateY(0);
            }
        }

        /* Modal enhancements */
        .modal-content {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #007bff, #6610f2);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .modal-body {
            padding: 2rem;
        }

        .form-select,
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* Icon animations */
        .styled-tbody .bi {
            transition: transform 0.3s ease;
        }

        .styled-tbody .btn:hover .bi {
            transform: scale(1.1);
        }
    </style> --}}

    <div class="container-fluid py-4">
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
                        <div class="d-flex justify-content-start align-items-center ms-2">
                            <h2 class="mb-0 text-dark">
                                <i class="bi bi-newspaper me-2"></i>Pengajuan Artikel
                            </h2>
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
                                        <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0">
                                                    <i class="bi bi-search"></i>
                                                </span>
                                                <input type="text" class="form-control border-0 bg-light" name="title"
                                                    id="title" placeholder="Cari Judul Artikel..."
                                                    value="{{ request('title') }}">
                                            </div>
                                        </div>
                                        <!-- Filter Kategori -->
                                        <div class="col-md-3">
                                            <select class="form-select border-0 bg-light" name="category_id"
                                                id="category_id">
                                                <option value="">Semua Kategori</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Filter Penulis -->
                                        <div class="col-md-3">
                                            <select class="form-select border-0 bg-light" name="penulis_id" id="penulis_id">
                                                <option value="">Semua Penulis</option>
                                                @foreach ($penulis as $p)
                                                    <option value="{{ $p->id }}"
                                                        {{ request('penulis_id') == $p->id ? 'selected' : '' }}>
                                                        {{ $p->nama_lengkap }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary px-4"
                                                      data-bs-toggle="tooltip"
                                                      title="Cari Artikel"
                                                      >
                                                    <i class="bi bi-search me-2"></i>
                                                </button>
                                                <a href="{{ url()->current() }}" class="btn btn-light px-4">
                                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">Total Artikel: {{ $articles->total() }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-0">
                                <!-- resources/views/admin/articles/index.blade.php -->                           
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center" scope="col">No</th>
                                                <th class="text-center">Judul</th>
                                                <th class="text-center">Kategori</th>
                                                <th class="text-center">Penulis</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Tanggal</th>
                                                <th class="text-center">Komentar</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider styled-tbody">
                                            @if ($articles->isEmpty())
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <div class="d-flex flex-column align-items-center gap-2">
                                                            <i class="bi bi-inbox fs-4 text-secondary"></i>
                                                            <p class="text-secondary mb-0">Tidak ada data yang ditemukan</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                                @forelse ($articles as $item)
                                                    <tr>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $loop->iteration + $articles->firstItem() - 1 }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">{{ $item->title }}</td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $item->category->name ?? '-' }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $item->penulis->nama_lengkap ?? 'Unknown' }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ ucfirst($item->status) }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            {{ $item->created_at->format('d F Y') }}
                                                        </td>
                                                        <td class="small fw-semi-bold text-center">
                                                            @if ($item->comments->count() > 0)
                                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                                    data-bs-target="#commentModal{{ $item->id }}">
                                                                    <i class="bi bi-chat-left-dots"></i>
                                                                    {{ $item->comments->count() }}
                                                                </button>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td class="d-flex">

                                                            <button type="button" class="btn btn-outline-primary btn-sm me-2"
                                                                data-bs-toggle="modal" title="Ubah Status" data-bs-target="#statusModal"
                                                                data-id="{{ $item->id }}"
                                                                data-title="{{ $item->title }}"
                                                                data-status="{{ $item->status }}">                                                                
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>

                                                            <a href="/admin/pengajuan/detail/{{ $item->slug }}"
                                                                class="btn btn-sm btn-outline-success me-5"
                                                                title="Detail Article"
                                                                      data-bs-toggle="tooltip">
                                                            
                                                                <i class="bi bi-eye"></i>
                                                            </a>

                                                        </td>
                                                    </tr>
                                                    <!-- Modal untuk Komentar -->
                                                    <div class="modal fade" id="commentModal{{ $item->id }}"
                                                        tabindex="-1"
                                                        aria-labelledby="commentModalLabel{{ $item->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="commentModalLabel{{ $item->id }}">Komentar
                                                                        untuk: {{ $item->title }}</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    @forelse ($item->comments as $comment)
                                                                        <p>
                                                                            <strong>{{ $comment->admin->nama_lengkap ?? 'Admin' }}</strong>
                                                                            ({{ $comment->created_at->format('d M Y H:i') }})
                                                                            :
                                                                            {{ $comment->comment }}
                                                                        </p>
                                                                    @empty
                                                                        <p>Tidak ada komentar.</p>
                                                                    @endforelse
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Tutup</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center">Tidak ada artikel ditemukan
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            @endif
                                        </tbody>
                                    </table>
                                    <div class="px-3 py-2">
                                        {{ $articles->links('vendor.pagination.bootstrap-5') }}
                                    </div>
                                </div>

                                <!-- Modal tunggal -->
                                <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form id="statusForm" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="statusModalLabel">Ubah Status</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="status" class="form-label">Status</label>
                                                        <select class="form-select" id="status" name="status"
                                                            required>
                                                            <option value="published">Published</option>
                                                            <option value="rejected">Rejected</option>
                                                            <option value="pending">Pending</option>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3 d-none" id="commentWrapper">
                                                        <label for="comment" class="form-label">Komentar
                                                            (opsional)</label>
                                                        <textarea class="form-control" id="comment" name="comment" rows="4"></textarea>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>


                                <script></script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setStatus(status, articleId) {
            document.getElementById('status' + articleId).value = status;
        }

        const statusModal = document.getElementById('statusModal');
        statusModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const title = button.getAttribute('data-title');
            const status = button.getAttribute('data-status');

            // Set judul modal
            statusModal.querySelector('.modal-title').textContent = "Ubah Status: " + title;

            // Set action form
            const form = document.getElementById('statusForm');
            form.action = "/admin/pengajuan/review/" + id;

            // Set default status
            const statusSelect = document.getElementById('status');
            statusSelect.value = status;

            // Atur tampilan komentar sesuai status awal
            toggleComment(status);

            // Reset komentar biar fresh
            document.getElementById('comment').value = "";
        });

        // Fungsi untuk show/hide komentar
        function toggleComment(status) {
            const commentWrapper = document.getElementById('commentWrapper');
            if (status === 'rejected') {
                commentWrapper.classList.remove('d-none');
            } else {
                commentWrapper.classList.add('d-none');
            }
        }

        // Event listener saat dropdown status berubah
        document.getElementById('status').addEventListener('change', function() {
            toggleComment(this.value);
        });
    </script>



@endsection
