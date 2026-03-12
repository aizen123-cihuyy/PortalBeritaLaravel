@extends('penulis.layout.templatepenulis') {{-- Atau sesuaikan dengan layout kamu --}}

@section('content')
<div class="container mt-4">
    <h2>Edit Artikel</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/penulis/articles/update/{{ $article->slug }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $article->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Singkat</label>
            <textarea name="desc" class="form-control">{{ old('desc', $article->desc) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Konten</label>
            <textarea name="content" class="form-control" rows="5">{{ old('content', $article->content) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <input type="text" name="status" value="{{ old('status', $article->status) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Publikasi</label>
            <input type="date" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label><br>
            <img id="imagePreview" src="{{ $article->image ? asset('storage/' . $article->image) : 'https://via.placeholder.com/200x150?text=Preview' }}" 
                 class="img-thumbnail mb-2" width="200" height="150" alt="Preview">
            <input type="file" name="image" class="form-control" onchange="previewImage(event)">
        </div>

        <button type="submit" class="btn btn-primary">Update Artikel</button>
    </form>
</div>
<script>
  function previewImage(event) {
      const [file] = event.target.files;
      const preview = document.getElementById('imagePreview');

      if (file) {
          preview.src = URL.createObjectURL(file);
      }
  }
</script>
@endsection


