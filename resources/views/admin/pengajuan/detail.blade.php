@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">
  <h2>Detail Artikel: {{ $article->title }}</h2>
  <div class="card">
      <div class="card-body">
          <p><strong>Kategori:</strong> {{ $article->category->name ?? '-' }}</p>
          <p><strong>Penulis:</strong> {{ $article->penulis->nama_lengkap ?? 'Unknown' }}</p>
          <p><strong>Status:</strong> {{ ucfirst($article->status) }}</p>
          <p><strong>Tanggal Dibuat:</strong> {{ $article->created_at->format('d F Y') }}</p>
          <p><strong>Isi:</strong> {!! $article->content !!}</p>
          @if ($article->image)
              <p><strong>Gambar:</strong><br><img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid" style="max-width: 300px;"></p>
          @endif
          <p><strong>Komentar:</strong></p>
          @forelse ($article->comments as $comment)
              <p>
                  <strong>{{ $comment->admin->nama_lengkap ?? 'Admin' }}</strong>
                  ({{ $comment->created_at->format('d M Y H:i') }}): 
                  {{ $comment->comment }}
                  <form action="/admin/article/comments/{{ $comment->id }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus komentar ini?')">Hapus</button>
                  </form>
              </p>
          @empty
              <p>Tidak ada komentar.</p>
          @endforelse
      </div>
      <div class="card-footer">
          <a href="/admin/pengajuan" class="btn btn-secondary">Kembali</a>
      </div>
  </div>
</div>
@endsection