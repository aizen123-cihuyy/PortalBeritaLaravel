@extends('admin.dashboard')
@section('title', 'Detail Penulis')

<style>
    .custom-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
    }

    .page-header {
        margin-bottom: 2rem;
    }

    .author-image {
        width: 300px;
        height: auto;
        border-radius: 12px;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .image-placeholder {
        max-width: 300px;
        width: 300px;
        height: auto;
        border-radius: 12px;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px dashed #e9ecef;
    }

    .info-label {
        font-weight: 600;
        color: #344767;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .info-value {
        color: #555;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .custom-btn {
        padding: 10px 24px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .custom-btn:hover {
        transform: translateY(-1px);
    }

    .stats-card {
        border-radius: 10px;
        padding: 1.5rem;
        height: 100%;
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-2px);
    }

    .stats-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stats-value {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .stats-label {
        color: #6c757d;
        font-size: 0.875rem;
    }

    .activity-item {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        background-color: #f8f9fa;
    }

    .activity-date {
        font-size: 0.875rem;
        color: #6c757d;
    }
</style>

@section('content')
    <div class="container-fluid px-4">
        <!-- Header Section -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0 text-dark fw-semibold">
                    <i class="bi bi-person-badge me-2 text-primary"></i>Detail Penulis
                </h2>
                <div class="d-flex gap-2">
                    <a href="/admin/authors/edit/{{ $penulis->slug }}" class="btn btn-primary custom-btn">
                        <i class="bi bi-pencil-square me-2"></i>Edit
                    </a>
                    <a href="/admin/authors" class="btn btn-light custom-btn">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Profile Card -->
            <div class="col-lg-12">
                <div class="custom-card">
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-4 text-center mb-4 mb-md-0">
                                @if ($penulis->foto)
                                    <img src="{{ asset('storage/' . $penulis->foto) }}" alt="{{ $penulis->nama_lengkap }}"
                                        class="author-image mb-3">
                                @else
                                    <div class="image-placeholder mb-3">
                                        <i class="bi bi-person text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <div class="info-label">Username</div>
                                    <div class="info-value">{{ $penulis->username }}</div>
                                </div>
                                <div class="mb-4">
                                    <div class="info-label">Nama Lengkap</div>
                                    <div class="info-value">{{ $penulis->nama_lengkap }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <div class="info-label">Alamat</div>
                                    <div class="info-value">{{ $penulis->alamat ?: 'Tidak ada alamat' }}</div>
                                </div>
                                <div class="mb-4">
                                    <div class="info-label">Bergabung Sejak</div>
                                    <div class="info-value">{{ $penulis->created_at->format('d F Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
