<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Penulis;

class ArtikelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web'); // Hanya admin yang bisa akses
    }

    public function index(Request $request)
    {
        $query = Article::query();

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

        // Data kategori dan penulis untuk dropdown
        $categories = Category::select('id', 'name')->get();
        $penulis = Penulis::select('id', 'nama_lengkap')->get(); // Optimasi query
        $article = Article::all();
        $article = $query->with(['category', 'penulis', 'comments.admin'])
            ->orderBy('id', 'desc')
            ->paginate(5);
        return view('admin.artikel.index', compact('article', 'categories', 'penulis'));
    }

    public function category(Request $request)
    {
        $query = Category::query();

        if (!empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Ambil data artikel dengan relasi
        $categories = $query->with('articles')->get();
        $categories = $query->paginate(5);
        $categories->appends($request->all());

        return view('admin.kategori.index', compact('categories'));
    }
}
