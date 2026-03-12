<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Materi;
use App\Models\User;
use App\Models\Penulis;


class Halaman extends Controller
{
    public function index()
    {
        return view('halaman.konsultasi');
    }

    public function team()
    {
        return view('halaman.team');
    }


   public function kategori($slug)
    {
        $kategori = Category::where('slug', $slug)->firstOrFail();

        $query = Article::with('category', 'penulis')
            ->where('category_id', $kategori->id)
            ->where('status', 'published');

        // Add search filter if title query parameter exists
        if (request()->has('title')) {
            $query->where('title', 'like', '%' . request('title') . '%');
        }

        $artikel = $query->latest()->paginate(6);

        $penulis = Penulis::whereIn('id', $artikel->pluck('penulis_id'))->get();

        return view('halaman.kategori', [
            'kategori' => $kategori,
            'artikel' => $artikel,
            'penulis' => $penulis
        ]);
    }



    public function visimisi()
    {
        return view('halaman.visimisi');
    }

    public function litigasi()
    {
        return view('halaman.litigasi');
    }

    public function nonlitigasi()
    {
        return view('halaman.nonlitigasi');
    }

    public function edukasi()
    {
        $materi = Materi::query();

        if (!empty(request('judul'))) {
            $materi->where('judul', 'like', '%' . request('judul') . '%');
        }

        if (!empty(request('tanggal_upload'))) {
            $materi->whereDate('created_at', request('tanggal_upload'));
            // Atau kalau kamu punya kolom sendiri: $materi->whereDate('tanggal_upload', ...)
        }

        $materi->orderBy('created_at', 'desc');
        $materi = $materi->paginate(10);
        return view('halaman.edukasi', compact('materi'));
    }

    public function berita()
    {
        // Ambil hanya kategori dengan ID 9
        $category = Category::find(9);

        // Ambil 3 artikel terbaru dari kategori ID 9
        $articles = Article::where('category_id', 9)
            ->where('status', 'published')
            ->latest()
            ->paginate(6);

        // Ambil hanya penulis yang terkait dengan artikel di $articles
        $penulis = Penulis::whereIn('id', $articles->pluck('penulis_id'))->get();

        // Kirim data ke view
        return view('halaman.berita', compact('category', 'articles', 'penulis'));
    }

    public function pidana()
    {
        $category = Category::find(8);
        $articles = Article::where('category_id', 8)
            ->where('status', 'published')
            ->latest()
            ->paginate(6);

        $penulis = Penulis::whereIn('id', $articles->pluck('penulis_id'))->get();

        return view('halaman.pidana', compact('category', 'articles', 'penulis'));
    }

    public function show($slug)
    {
        $categories = Category::all();
        $article = Article::where('slug', $slug)->firstOrFail();
        $popularArticles = Article::where('status', 'published')
            ->orderByDesc('views')
            ->take(5)
            ->get();
        $article->increment('views');
        return view('show', compact('article', 'categories', 'popularArticles'));
    }
}
