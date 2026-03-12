<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Penulis;
use Illuminate\Http\Request;
use PhpParser\Node\FunctionLike;

class Beranda extends Controller
{
    public function index()
    {
        // Ambil kategori yang punya artikel published saja (maksimal 5 kategori)
        $categories = Category::select('id', 'name', 'slug')
            ->whereHas('articles', function ($query) {
                $query->where('status', 'published');
            })
            ->take(5)
            ->get();

        // Ambil 1 artikel terbaru yang statusnya published, dengan relasi kategori
        $headline = Article::with('category')
            ->select('id', 'title', 'slug', 'image', 'created_at', 'category_id')
            ->where('status', 'published')
            ->latest()
            ->first();

        // Featured articles (sebaiknya pakai flag khusus), dengan relasi kategori
        $featuredArticles = Article::with('category')
            ->select('id', 'title', 'slug', 'image', 'created_at', 'category_id')
            ->where('status', 'published')
            ->whereIn('title', [
                'Batasan Kebebasan Berpendapat dan Tindak Pidana Penghinaan di Media Sosial: Analisis UU ITE',
                'Gugatan Ganti Rugi Akibat Perbuatan Melawan Hukum: Analisis Unsur-Unsur Pasal 1365 KUHPerdata',
                'Siaran Pers Tolak Gelar Pahlawan untuk Soeharto: Penjahat Tidak Layak diberi Gelar Pahlawan!',
            ])
            ->orderByRaw("FIELD(title, 'Batasan Kebebasan Berpendapat dan Tindak Pidana Penghinaan di Media Sosial: Analisis UU ITE', 'Gugatan Ganti Rugi Akibat Perbuatan Melawan Hukum: Analisis Unsur-Unsur Pasal 1365 KUHPerdata', 'Siaran Pers Tolak Gelar Pahlawan untuk Soeharto: Penjahat Tidak Layak diberi Gelar Pahlawan!')")
            ->take(2)
            ->get();

        // Ambil artikel per kategori (hanya yang published), dengan relasi kategori sudah otomatis
        $articlesByCategory = Category::with(['articles' => function ($query) {
            $query->where('status', 'published')->latest()->take(10);
        }])->get();

        // Ambil 10 artikel dengan views terbanyak, dengan relasi kategori
        $popularArticles = Article::with('category')
            ->select('id', 'title', 'slug', 'image', 'views', 'created_at', 'category_id')
            ->where('status', 'published')
            ->orderByDesc('views')
            ->take(3)
            ->get();

        // Ambil semua data penulis
        $penulis = Penulis::select('id', 'nama_lengkap', 'foto')->get();

        // dd($articlesByCategory);
        return view('beranda', compact(
            'categories',
            'headline',
            'featuredArticles',
            'articlesByCategory',
            'popularArticles',
            'penulis'
        ));
    }


    public function show($slug)
    {
        $categories = Category::select('id', 'name');
        $article = Article::where('slug', $slug)->firstOrFail();
        $popularArticles = Article::where('status', 'published')
            ->orderByDesc('views')
            ->take(5)
            ->get();
        $article->increment('views');
        return view('show', compact('article', 'categories', 'popularArticles'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q'); // ambil input dari form

        $articles = Article::with('category')
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%$query%")
                    ->orWhere('content', 'like', "%$query%");
            })
            ->latest()
            ->paginate(6);

        $popularArticles = Article::with('category')
            ->where('status', 'published')
            ->orderByDesc('views')
            ->take(5)
            ->get();

        return view('search', compact('articles', 'query', 'popularArticles'));
    }
}
