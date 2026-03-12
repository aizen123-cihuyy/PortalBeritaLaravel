<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Notification;
use App\Models\Penulis;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function index()
    {
        $admin = Auth::guard('web')->user();

        $categories = Category::all();
        $articles   = Article::all();
        $penulis    = Penulis::all();
        $comments   = ArticleComment::all();

        $penulisCount  = $penulis->count();
        $articleCount  = $articles->count();
        $categoryCount = $categories->count();

        $articleCountByPenulis = [];
        foreach ($penulis as $item) {
            $articleCountByPenulis[$item->nama_lengkap] =
                Article::where('penulis_id', $item->id)->count();
        }

        $articleCountByCategory = [];
        foreach ($categories as $category) {
            $articleCountByCategory[$category->name] =
                Article::where('category_id', $category->id)->count();
        }

        // 🔥 ambil top 5 artikel berdasarkan views
        $topArticles = Article::orderBy('views', 'desc')
            ->take(5)
            ->get(['title', 'views', 'image', 'published_at', 'status']);

        // 🔔 ambil notifikasi untuk admin yang sedang login
        $notifications = Notification::where('user_id', $admin->id)
            ->latest()
            ->take(10)
            ->get();

        $unreadCount = Notification::where('user_id', $admin->id)
            ->where('is_read', 0)
            ->count();

        return view('admin.dashboardadmin', compact(
            'categories',
            'articles',
            'articleCount',
            'categoryCount',
            'articleCountByCategory',
            'penulis',
            'penulisCount',
            'articleCountByPenulis',
            'comments',
            'notifications',
            'unreadCount',
            'topArticles'
        ));
    }




    public function editprofile(Request $request)
    {
        $admin = Auth::guard('web')->user();
        $admin = User::all();
        return view('admin.editprofile', compact('admin'));
    }


    public function updateprofile(Request $request, $id)
    {
        $admin = Auth::guard('web')->user();

        $user = User::findOrFail($id);

        // Validasi data
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'nama_lengkap' => 'required|string|max:255',
            'password' => 'nullable|string|confirmed|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Update foto jika ada
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            // Simpan foto baru
            $path = $request->file('foto')->store('foto_profile', 'public');
            $user->foto = $path;
        }

        // dd($user);

        // Update data lain
        $user->username = $validated['username'];
        $user->nama_lengkap = $validated['nama_lengkap'];

        // Jika password baru diisi
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}
