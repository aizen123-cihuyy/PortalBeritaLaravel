<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Penulis;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web'); // Hanya admin yang bisa akses
    }

    public function pengajuan(Request $request)
    {
        $query = Article::query();

        // Filter default: hanya artikel pending
        $query->where('status', 'pending');

        // Filter berdasarkan kategori
        if (!empty($request->category_id)) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan judul
        if (!empty($request->title)) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // Filter berdasarkan penulis
        if (!empty($request->penulis_id)) {
            $query->where('penulis_id', $request->penulis_id);
        }

        // Filter berdasarkan status (jika admin ingin melihat semua status)
        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Ambil data artikel dengan relasi
        $articles = $query->with(['category', 'penulis', 'comments.admin'])
            ->orderBy('id', 'asc')
            ->paginate(5);

        // Tambahkan query string ke pagination
        $articles->appends($request->all());

        // Data kategori dan penulis untuk dropdown
        $categories = Category::all();
        $penulis = Penulis::select('id', 'nama_lengkap')->get(); // Optimasi query
        return view('admin.pengajuan.index', compact('articles', 'categories', 'penulis'));
    }

 
    public function review(Request $request, Article $article)
    {
        $request->validate([
            'status' => 'required|in:pending,published,rejected',
            'comment' => 'nullable|string|max:1000',
        ]);
    
        // Update status artikel
        $article->status = $request->status;        
    
        $article->save();
    
        // Simpan komentar jika ada
        if ($request->comment) {
            ArticleComment::create([
                'article_id' => $article->id,
                'admin_id' => Auth::guard('web')->id(),
                'comment' => $request->comment,
            ]);
        }
    
        return redirect()->route('admin.pengajuan.index')->with('success', 'Status artikel diperbarui.');
    }

    public function deleteComment(ArticleComment $comment)
    {
        // (Opsional) Pastikan hanya admin yang membuat komentar yang bisa menghapus
        // if ($comment->admin_id !== Auth::guard('web')->id()) {
        //     return redirect()->back()->with('error', 'Anda tidak berhak menghapus komentar ini.');
        // }

        $comment->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Komentar berhasil dihapus.');
    }

    public function show($slug)
    {
        $article = Article::with(['category', 'penulis', 'comments.admin'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('admin.pengajuan.detail', compact('article'));
    }   
}
