<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Penulis;
use Mews\Purifier\Facades\Purifier;


class PenulisCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if (!empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $categories = $query->paginate(5);
        $categories->appends($request->all());

        return view('penulis.category.index', compact('categories'));
    }

    public function create()
    {
        return view('penulis.category.create');
    }

    public function store(Request $request)
    {
        // Validasi data yang diterima dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
        ]);

        // Jika $request->slug ada/tidak kosong, gunakan nilainya. Jika kosong, gunakan nilai setelah :
        $slug = $request->slug ?: Str::slug($request->name);

        $originalSlug = $slug;
        $count = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '_' . $count;
            $count++;
        }

        // Simpan kategori baru ke database
        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => Purifier::clean($request->description),

        ]);


        // Redirect ke halaman index dengan pesan sukses
        return redirect('/penulis/category')->with('success', 'Data Berhasil Disimpan.');
    }

    public function edit($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        return view('/penulis/category/edit', compact('category'));
    }

    public function update(Request $request, $slug)
    {
        // 1. Temukan kategori berdasarkan slug atau gagal
        $category = Category::where('slug', $slug)->firstOrFail();

        // 2. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
        ]);

        // 3. Generate slug otomatis jika kosong
        $newSlug = $request->slug ?: Str::slug($request->name);

        // 4. Pastikan slug unik (kecuali untuk data saat ini)
        if ($newSlug !== $category->slug) {
            $originalSlug = $newSlug;
            $count = 1;
            while (Category::where('slug', $newSlug)->where('id', '!=', $category->id)->exists()) {
                $newSlug = $originalSlug . '-' . $count;
                $count++;
            }
        }

        // 5. Update data
        $category->update([
            'name' => $request->name,
            'slug' => $newSlug,
            'description' => $request->description,
        ]);

        // 6. Redirect dengan pesan sukses
        return redirect('/penulis/category')->with('success', 'Data Berhasil diubah');
    }

    public function destroy($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $category->delete();
        return redirect('/penulis/category')->with('success', 'Data Berhasil dihapus');
    }
}
