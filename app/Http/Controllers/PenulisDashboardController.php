<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Penulis;
use App\Models\Article;
use Illuminate\Support\Facades\Auth; // Import Auth facade
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;



class PenulisDashboardController extends Controller
{
    public function index()
    {
        // Ambil penulis yang sedang login
        $penulis = Auth::guard('penulis')->user();

        // Ambil semua kategori
        $categories = Category::all();

        // Ambil artikel yang hanya ditulis oleh penulis yang sedang login
        $articles = Article::where('penulis_id', $penulis->id)->get();

        // Hitung jumlah artikel dari penulis
        $articleCount = $articles->count();

        // Hitung jumlah kategori (tidak berubah)
        $categoryCount = $categories->count();

        // Hitung jumlah artikel per kategori yang ditulis oleh penulis tersebut
        $articleCountByCategory = [];
        foreach ($categories as $category) {
            $articleCountByCategory[$category->name] = Article::where('penulis_id', $penulis->id)
                ->where('category_id', $category->id)
                ->count();
        }

        return view('penulis.dashboard', compact(
            'categories',
            'articles',
            'articleCount',
            'categoryCount',
            'articleCountByCategory',
            'penulis'
        ));
    }

    public function editProfile()
    {
        // Ambil penulis yang sedang login
        $penulis = Auth::guard('penulis')->user();
        $penulis = Penulis::findOrFail($penulis->id);

        return view('penulis.editProfile', compact('penulis'));
    }

    public function updateProfile(Request $request, $id)
    {
        $penulis = Penulis::findOrFail($id);

        // Validasi input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string',
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update data dasar
        $penulis->nama_lengkap = $request->nama_lengkap;
        $penulis->alamat = $request->alamat;

        // Update password jika diisi
        if ($request->filled('password')) {
            $penulis->password = Hash::make($request->password);
        }

        // Proses upload foto jika ada
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($penulis->foto && Storage::exists('public/' . $penulis->foto)) {
                Storage::delete('public/' . $penulis->foto);
            }

            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('foto_penulis', 'public');
            $penulis->foto = $fotoPath;
        }

        $penulis->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
