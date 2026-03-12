<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Penulis;
use Illuminate\Support\Facades\DB;
use Mews\Purifier\Facades\Purifier;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\EdtArticleRequest;
use App\Models\Notification;
use App\Models\User;

class PenulisArtikelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:penulis'); // Pastikan hanya penulis yang login yang bisa akses
    }

    public function index()
    {
        $query = Article::query()
            ->where('penulis_id', Auth::guard('penulis')->user()->id); // Hanya artikel milik penulis yang login

        if (!empty(request()->category_id)) {
            $query->where('category_id', request()->category_id);
        }

        if (!empty(request()->title)) {
            $query->where('title', 'like', '%' . request()->title . '%');
        }

        if (!empty(request()->views)) {
            $query->where('views', request()->views);
        }

        if (!empty(request()->start_date)) {
            $query->where('published_at', '>=', request()->start_date);
        }

        if (!empty(request()->status)) {
            $query->where('status', request()->status);
        }

        $article = $query->with(['category', 'penulis', 'comments.admin'])
            ->orderBy('id', 'desc')
            ->paginate(3);
        $article->appends(request()->all());

        $categories = Category::all(); // Untuk filter kategori
        $penulis = Penulis::all(); // Untuk filter penulis (opsional, bisa dihapus jika tidak diperlukan)

        return view('penulis.articles.index', compact('article', 'categories', 'penulis'));
    }

    public function detail($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('penulis.articles.detail', compact('article'));
    }

    public function create()
    {
        $penulis = Auth::guard('penulis')->user(); // Ambil objek user, bukan hanya username
        $categories = Category::all(); // Ambil semua kategori
        return view('penulis.articles.create', compact('categories', 'penulis'));
    }

    // app/Http/Controllers/Penulis/ArticleController.php

    public function store(StoreArticleRequest $request)
    {
        $validated = $request->validated();

        $article = new Article();
        $article->category_id = $validated['category_id'];
        $article->title = $validated['title'];
        $article->slug = Str::slug($validated['title']) . '-' . time();

        // Decode entitas HTML sebelum dibersihkan
        $article->desc = Purifier::clean(html_entity_decode($validated['desc']));
        $article->content = Purifier::clean(html_entity_decode($validated['content']));

        $article->penulis_id = Auth::guard('penulis')->id();
        $article->status = $validated['status'];
        $article->published_at = $validated['published_at'] ?? null;
        $article->views = 0;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
            $article->image = $imagePath;
        }

        // (Opsional tapi bagus) transaksi biar konsisten
        DB::transaction(function () use ($article) {
            $article->save();

            // Ambil semua admin (users) sebagai penerima notif
            $adminIds = User::pluck('id'); // ->where('role','admin') kalau ada kolom role

            $penulis = Auth::guard('penulis')->user();
            $now = now();

            // Siapkan data bulk insert
            $rows = $adminIds->map(function ($adminId) use ($article, $penulis, $now) {
                return [
                    'user_id'    => $adminId,
                    'article_id' => $article->id,
                    'penulis_id' => $penulis?->id,
                    'title'      => 'Artikel Baru',
                    'message'    => 'Penulis ' . ($penulis?->nama_lengkap ?? 'Tidak diketahui') .
                        ' membuat artikel "' . $article->title . '"',
                    'is_read'    => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })->toArray();

            if (!empty($rows)) {
                Notification::insert($rows);
            }
        });

        return redirect()->route('penulis.articles.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }


    public function edit($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail(); // findOrFail($slug);
        $categories = Category::all(); // Ambil semua kategori
        return view('/penulis/articles/edit', compact('article', 'categories'));
    }

    public function update(EdtArticleRequest $request, $slug)
    {
        $validated = $request->validated();
        // Temukan artikel berdasarkan slug
        $article = Article::where('slug', $slug)->firstOrFail();

        // Update data artikel
        $article->category_id = $validated['category_id'];
        $article->title = $validated['title'];
        $article->slug = Str::slug($validated['title']) . '-' . time(); // Slug unik
        // Decode entitas HTML sebelum dibersihkan
        $article->desc = Purifier::clean(html_entity_decode($validated['desc']));
        $article->content = Purifier::clean(html_entity_decode($validated['content']));

        $article->status = 'pending';
        $article->published_at = $validated['published_at'] ?? null;

        // Proses upload gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
            }

            // Simpan gambar baru
            $imagePath = $request->file('image')->store('articles', 'public');
            $article->image = $imagePath;
        }

        // Simpan perubahan
        $article->save();

        // Redirect dengan pesan sukses
        return redirect('/penulis/articles/')->with('success', 'Article updated successfully.');
    }

    public function destroy($slug)
    {
        // Temukan artikel berdasarkan slug
        $article = Article::where('slug', $slug)->firstOrFail();

        // Hapus gambar jika ada
        if ($article->image && Storage::disk('public')->exists($article->image)) {
            Storage::disk('public')->delete($article->image);
        }

        // Hapus artikel
        $article->delete();

        // Redirect dengan pesan sukses
        return redirect('/penulis/articles/')->with('success', 'Article deleted successfully.');
    }
}
