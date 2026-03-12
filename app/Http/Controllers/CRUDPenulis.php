<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Penulis;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Article;
use App\Models\Category;
use App\Models\ArticleComment;

class CRUDPenulis extends Controller
{
    public function index()
    {
        // Search data penulis
        $query = Penulis::query();
        if (!empty(request('search'))) { // Menggunakan 'search' sebagai parameter
            $query->where('nama_lengkap', 'like', '%' . request('search') . '%');
        }
        // Ambil semua data penulis dari database
        $penulis = $query->orderBy('id', 'desc')->paginate(5);
        $penulis->appends(request()->all());

        // Tampilkan view dengan data penulis
        return view('admin.authors.index', compact('penulis'));
    }

    public function create()
    {
        $penulis = Penulis::all();
        return view('admin.authors.create');
    }
    public function store(Request $request)
    {
        $password = Hash::make('12345');
        $request->validate([
            'username' => 'required|string|max:255|unique:penulis,username',
            'nama_lengkap' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'alamat' => 'nullable|string|max:500',
        ]);

        $slug = $request->slug ?: Str::slug($request->nama_lengkap);
        $originalSlug = $slug;
        $count = 1;
        while (Penulis::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('penulis', 'public');
        }

        Penulis::create([
            'username' => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'password' => $password,
            'slug' => $slug,
            'foto' => $fotoPath,
            'alamat' => $request->alamat,
        ]);

        return redirect('/admin/authors')->with('success', 'Data Berhasil Disimpan.');
    }

    public function detail($slug)
    {
        $penulis = Penulis::where('slug', $slug)->firstOrFail();
        return view('admin.authors.detail', compact('penulis'));
    }

    public function edit($slug)
    {
        $penulis = Penulis::where('slug', $slug)->firstOrFail();
        return view('admin.authors.edit', compact('penulis'));
    }

    public function update(Request $request, $slug)
    {
        $penulis = Penulis::where('slug', $slug)->firstOrFail();

        $request->validate([
            'username' => 'required|string|max:255|unique:penulis,username,' . $penulis->id,
            'nama_lengkap' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'alamat' => 'nullable|string|max:500',
        ]);

        $penulis->username = $request->username;
        $penulis->nama_lengkap = $request->nama_lengkap;
        $penulis->slug = $request->slug ?: Str::slug($request->nama_lengkap);
        $penulis->alamat = $request->alamat;

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($penulis->foto) {
                Storage::disk('public')->delete($penulis->foto);
            }
            $penulis->foto = $request->file('foto')->store('penulis', 'public');
        }

        $penulis->save();

        return redirect('/admin/authors')->with('success', 'Data Berhasil Diupdate.');
    }

    public function show($slug)
    {
        $penulis = Penulis::where('slug', $slug)->firstOrFail();
        $articles = Article::where('penulis_id', $penulis->id)->paginate(5);
        $categories = Category::all();
        $comments = ArticleComment::where('penulis_id', $penulis->id)->paginate(5);

        return view('admin.authors.show', compact('penulis', 'articles', 'categories', 'comments'));
    }

    public function resetpassword($slug)
    {
        $penulis = Penulis::where('slug', $slug)->firstOrFail();
        $penulis->password = Hash::make('12345');
        $penulis->save();

        return redirect('/admin/authors')->with('success', 'Password Berhasil Direset.');
    }

    public function destroy($slug)
    {
        $penulis = Penulis::where('slug', $slug)->firstOrFail();

        // Hapus foto jika ada
        if ($penulis->foto) {
            Storage::disk('public')->delete($penulis->foto);
        }

        $penulis->delete();

        return redirect('/admin/authors')->with('success', 'Data Berhasil Dihapus.');
    }

    

}
