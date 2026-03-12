@extends('admin.dashboard')
@section('title', 'Edit Penulis')

<style>
.custom-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
}

.form-section {
    margin-bottom: 2rem;
}

.form-label {
    font-weight: 500;
    color: #344767;
    margin-bottom: 0.5rem;
}

.custom-input {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 10px 15px;
    transition: all 0.3s ease;
    background-color: #f8f9fa;
}

.custom-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.25);
    background-color: #fff;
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

.preview-image {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid #e9ecef;
}

.image-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    background-color: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px dashed #e9ecef;
}

.page-header {
    margin-bottom: 2rem;
}

.form-control-file {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 8px;
    background-color: #f8f9fa;
}

.invalid-feedback {
    font-size: 0.875rem;
    color: #dc3545;
    margin-top: 0.25rem;
}
</style>

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0 text-dark fw-semibold">
                <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Penulis
            </h2>
            <a href="/admin/authors/index" class="btn btn-light custom-btn">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Form Section -->
    <div class="custom-card">
        <div class="card-body p-4">
            <form action="/admin/authors/update/{{ $penulis->slug }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Username Field -->
                    <div class="col-md-6 form-section">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" 
                               class="form-control custom-input @error('username') is-invalid @enderror" 
                               id="username" 
                               name="username" 
                               value="{{ old('username', $penulis->username) }}"
                               placeholder="Masukkan username">
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Lengkap Field -->
                    <div class="col-md-6 form-section">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" 
                               class="form-control custom-input @error('nama_lengkap') is-invalid @enderror" 
                               id="nama_lengkap" 
                               name="nama_lengkap" 
                               value="{{ old('nama_lengkap', $penulis->nama_lengkap) }}"
                               placeholder="Masukkan nama lengkap">
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat Field -->
                    <div class="col-12 form-section">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control custom-input @error('alamat') is-invalid @enderror" 
                                  id="alamat" 
                                  name="alamat" 
                                  rows="3" 
                                  placeholder="Masukkan alamat">{{ old('alamat', $penulis->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Foto Field -->
                    <div class="col-12 form-section">
                        <label for="foto" class="form-label">Foto</label>
                        <div class="mb-3">
                            @if($penulis->foto)
                                <img src="{{ asset('storage/' . $penulis->foto) }}" 
                                     alt="Preview" 
                                     class="preview-image mb-3">
                            @else
                                <div class="image-placeholder mb-3">
                                    <i class="bi bi-image text-muted fs-4"></i>
                                </div>
                            @endif
                        </div>
                        <input type="file" 
                               class="form-control form-control-file @error('foto') is-invalid @enderror" 
                               id="foto" 
                               name="foto">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max. 2MB)</small>
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary custom-btn">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                            <button type="reset" class="btn btn-light custom-btn">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Preview image before upload
document.getElementById('foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('.preview-image');
            if (preview) {
                preview.src = e.target.result;
            } else {
                const newPreview = document.createElement('img');
                newPreview.src = e.target.result;
                newPreview.classList.add('preview-image', 'mb-3');
                document.querySelector('.image-placeholder').replaceWith(newPreview);
            }
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endsection