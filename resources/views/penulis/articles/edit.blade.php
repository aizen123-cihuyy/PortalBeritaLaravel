@extends('penulis.layout.templatepenulis')

@section('content')
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h2 class="card-title mb-4 fw-bold text-primary">
                            <i class="fas fa-edit me-2"></i>Edit Artikel
                        </h2>

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex">
                                    <i class="fas fa-exclamation-circle me-2 mt-1"></i>
                                    <div>
                                        <strong>Terjadi kesalahan!</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="/penulis/articles/update/{{ $article->slug }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-folder me-2 text-primary"></i>Kategori
                                </label>
                                <select name="category_id" class="form-select">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $article->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-heading me-2 text-primary"></i>Judul
                                </label>
                                <input type="text" name="title" value="{{ old('title', $article->title) }}"
                                    class="form-control" placeholder="Masukkan judul artikel">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-align-left me-2 text-primary"></i>Deskripsi Singkat
                                </label>
                                <textarea name="desc" id="desc" class="form-control" rows="3" placeholder="Masukkan deskripsi singkat">{{ old('desc',$article->desc)}}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-file-alt me-2 text-primary"></i>Konten
                                </label>
                                <textarea name="content" id="kontent" class="form-control" rows="5">{{ old('content',$article->content) }}</textarea>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-4 mb-md-0">
                                        <label class="form-label">
                                            <i class="fas fa-toggle-on me-2 text-primary"></i>Status
                                        </label>
                                        <input type="text" name="status" value="{{ old('status', $article->status) }}"
                                            class="form-control" placeholder="Status artikel">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-image input-icon"></i>
                                        Gambar Artikel
                                    </label>

                                    <div class="current-image-section mb-3">
                                        <div class="current-image-wrapper">
                                            <img id="imagePreview"
                                                src="{{ $article->image ? asset('storage/' . $article->image) : 'https://via.placeholder.com/200x150?text=Preview' }}"
                                                class="current-image img-thumbnail"
                                                style="width: 400px; height: 250px; object-fit: cover;" alt="Preview">
                                            <div class="image-overlay">
                                                <div class="text-white text-center">
                                                    <i class="fas fa-eye fa-2x mb-2"></i>
                                                    <div>{{ $article->image ? 'Gambar Saat Ini' : 'Belum Ada Gambar' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">

                                    <div class="file-upload-section">
                                        <div class="file-upload-wrapper">
                                            <input type="file" name="image" class="file-upload-input" id="imageInput"
                                                accept="image/*" onchange="previewImage(event)">
                                            <label for="imageInput" class="file-upload-label">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <div>
                                                    <div class="fw-bold">
                                                        {{ $article->image ? 'Klik untuk mengganti gambar' : 'Klik untuk upload gambar' }}
                                                    </div>
                                                    <small>atau drag & drop file di sini</small>
                                                    <div class="mt-1">
                                                        <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    @if ($article->image)
                                        <div class="mt-2">
                                            <small class="text-info">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Upload gambar baru untuk mengganti gambar saat ini
                                            </small>
                                        </div>
                                    @endif

                                    @error('image')
                                        <div class="text-danger mt-2">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>


                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save me-2"></i>Update Artikel
                                    </button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>       
         $(document).ready(function() {
            $('#desc').summernote({
                height: 150,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['fontsize', 'color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                ]
            });

            $('#kontent').summernote({
                height: 300,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['fontsize', 'color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                ]
            });
        });

    </script>

    <style>
        /* Custom styles */
        .form-control:focus,
        .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .card {
            border: none;
            border-radius: 10px;
        }

        .btn-primary {
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .alert {
            border-radius: 10px;
        }

        .img-thumbnail {
            border-radius: 8px;
        }

        .current-image-section {
            display: flex;
            justify-content: flex-start;
        }

        .current-image-wrapper {
            position: relative;
            display: inline-block;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .current-image-wrapper:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .current-image {
            border-radius: 12px !important;
            border: 2px solid #e5e7eb !important;
            transition: all 0.3s ease;
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .current-image-wrapper:hover .image-overlay {
            opacity: 1;
        }

        .file-upload-section {
            margin-top: 1rem;
        }

        .file-upload-wrapper {
            position: relative;
            display: block;
            width: 100%;
        }

        .file-upload-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
            z-index: 2;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1.5rem;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            background: #f9fafb;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #6b7280;
            min-height: 100px;
        }

        .file-upload-label:hover {
            border-color: #f59e0b;
            background: #fffbeb;
            color: #f59e0b;
            transform: translateY(-2px);
        }

        .file-upload-label i {
            font-size: 1.5rem;
        }

        /* Drag and drop states */
        .file-upload-label.dragover {
            border-color: #f59e0b !important;
            background: #fffbeb !important;
            color: #f59e0b !important;
            transform: scale(1.02);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .current-image-wrapper {
                width: 100%;
                text-align: center;
            }

            .current-image {
                width: 100% !important;
                max-width: 200px !important;
                height: auto !important;
            }
        }
    </style>
@endsection
