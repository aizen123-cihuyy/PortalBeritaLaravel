@extends('penulis.layout.templatepenulis')

@section('title', 'Tambah Artikel')

<style>
    .form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
    }

    .form-header {
        color: #1f2937;
        padding: 2rem;
        text-align: center;
        position: relative;
    }

    .form-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .form-header h2 {
        margin: 0;
        font-size: 2rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .form-header .subtitle {
        margin-top: 0.5rem;
        opacity: 0.9;
        font-size: 1rem;
        position: relative;
        z-index: 1;
    }

    .form-body {
        padding: 2.5rem;
    }

    .form-group {
        margin-bottom: 2rem;
        position: relative;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .form-control,
    .form-select {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 0.875rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fafafa;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        background: white;
        outline: none;
    }

    .form-control:hover,
    .form-select:hover {
        border-color: #9ca3af;
        background: white;
    }

    .input-icon {
        color: #6b7280;
        font-size: 1.1rem;
    }

    .file-upload-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .file-upload-input {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-upload-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 2rem;
        border: 2px dashed #d1d5db;
        border-radius: 12px;
        background: #f9fafb;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #6b7280;
    }

    .file-upload-label:hover {
        border-color: #4f46e5;
        background: #f0f9ff;
        color: #4f46e5;
    }

    .file-upload-label i {
        font-size: 2rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border: none;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
        background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
        color: #1f2937;
        text-decoration: none;
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 1.25rem;
        margin-bottom: 2rem;
    }

    .alert-danger {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #dc2626;
        border-left: 4px solid #dc2626;
    }

    .text-danger {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        padding-top: 2rem;
        border-top: 1px solid #e5e7eb;
        margin-top: 2rem;
    }

    .progress-indicator {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .progress-step {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: #f3f4f6;
        border-radius: 20px;
        color: #6b7280;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .floating-label {
        position: relative;
    }

    .floating-label .form-control:focus+.floating-label-text,
    .floating-label .form-control:not(:placeholder-shown)+.floating-label-text {
        transform: translateY(-1.5rem) scale(0.85);
        color: #4f46e5;
    }

    .floating-label-text {
        position: absolute;
        left: 1rem;
        top: 0.875rem;
        transition: all 0.3s ease;
        pointer-events: none;
        color: #6b7280;
        background: white;
        padding: 0 0.25rem;
    }

    @media (max-width: 768px) {
        .article-form-container {
            padding: 1rem;
        }

        .form-body {
            padding: 1.5rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }

    .note-editor.note-frame {
        border-radius: 12px;
        border: 2px solid #e5e7eb;
    }

    .note-editor.note-frame:focus-within {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }
</style>

@section('content')
    <div class="article-form-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-xl-12">
                    <div class="form-card">
                        <div class="form-header">
                            <h2><i class="fas fa-pen-fancy me-3"></i>Buat Artikel Baru</h2>
                            <p class="subtitle">Bagikan ide dan pemikiran Anda dengan dunia</p>
                        </div>

                        <div class="form-body">
                            <div class="progress-indicator">
                                <div class="progress-step">
                                    <i class="fas fa-edit"></i>
                                    <span>Tulis Artikel</span>
                                </div>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong>Terjadi kesalahan!</strong>
                                    </div>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="/penulis/articles/store" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="category_id" class="form-label">
                                        <i class="fas fa-folder input-icon"></i>
                                        Kategori Artikel
                                    </label>
                                    <select class="form-select" id="category_id" name="category_id" >
                                        <option value="">Pilih kategori yang sesuai...</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="text-danger">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="title" class="form-label">
                                        <i class="fas fa-heading input-icon"></i>
                                        Judul Artikel
                                    </label>
                                    <input type="text" class="form-control" id="title" name="title"
                                        value="{{ old('title') }}" placeholder="Masukkan judul artikel yang menarik..."
                                        >
                                    @error('title')
                                        <div class="text-danger">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="desc" class="form-label">
                                        <i class="fas fa-align-left input-icon"></i>
                                        Deskripsi Singkat
                                    </label>
                                    <textarea class="form-control" id="desc" name="desc" rows="4"
                                        placeholder="Tulis deskripsi singkat artikel Anda..." >{{ old('desc') }}</textarea>
                                    @error('desc')
                                        <div class="text-danger">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="content" class="form-label">
                                        <i class="fas fa-file-alt input-icon"></i>
                                        Konten Artikel
                                    </label>
                                    <textarea class="form-control" id="editor" name="content" rows="8"
                                        placeholder="Mulai menulis artikel Anda di sini..." >{{ old('content') }}</textarea>
                                    @error('content')
                                        <div class="text-danger">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="image" class="form-label">
                                        <i class="fas fa-image input-icon"></i>
                                        Gambar Artikel (Opsional)
                                    </label>
                                    <div class="file-upload-wrapper">
                                        <input type="file" class="file-upload-input" id="image" name="image"
                                            accept="image/*">
                                        <label for="image" class="file-upload-label">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <div>
                                                <div class="fw-bold">Klik untuk upload gambar</div>
                                                <small>atau drag & drop file di sini</small>
                                                <div class="mt-1">
                                                    <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    <div id="image-preview" class="mt-3" style="display: none;">
                                        <img id="preview-img" src="" alt="Preview"
                                            style="max-width: 200px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                        <button type="button" id="remove-image"
                                            class="btn btn-sm btn-outline-danger ms-2">
                                            <i class="fas fa-times"></i> Hapus
                                        </button>
                                    </div>
                                    @error('image')
                                        <div class="text-danger">
                                            <i class="fas fa-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <input type="hidden" name="status" value="pending">

                                <div class="form-actions">
                                    <a href="/penulis/articles" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i>
                                        Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submit-btn">
                                        <i class="fas fa-paper-plane me-2"></i>
                                        <span class="btn-text">Publikasikan Artikel</span>
                                        <span class="btn-loading d-none">
                                            <i class="fas fa-spinner fa-spin me-2"></i>
                                            Menyimpan...
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none;">
                <div class="modal-body text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="mb-3">Artikel Berhasil Disimpan!</h4>
                    <p class="text-muted">Artikel Anda telah disimpan dan menunggu persetujuan admin.</p>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="fas fa-check me-2"></i>
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>


    <script>
        $('#image').on('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview-img').attr('src', e.target.result);
                    $('#image-preview').show();
                };
                reader.readAsDataURL(file);
            } else {
                $('#image-preview').hide();
            }
        });

        $('#remove-image').on('click', function() {
            $('#image').val('');
            $('#preview-img').attr('src', '');
            $('#image-preview').hide();
        });

        $(document).ready(function() {
            $('#desc').summernote({
                height: 150,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['fontsize', 'color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                ]
            });

            $('#editor').summernote({
                height: 300,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['fontsize', 'color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                ]
            });
        });
    </script>
@endsection
