<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;



class MateriController extends Controller
{

    public function materiadmin(Request $request)
    {
        $materi = Materi::query();

        if (!empty(request('title'))) {
            $materi->where('judul', 'like', '%' . request('title') . '%');
        }

        if (!empty(request('tanggal_upload'))) {
            $materi->whereDate('tanggal_upload', request('tanggal_upload'));
        }

        if (!empty(request('nama_file'))) {
            $materi->where('nama_file', 'like', '%' . request('nama_file') . '%');
        }

        $materi->orderBy('created_at', 'desc');
        $materi = $materi->paginate(10); // Agar query tetap saat pagination

        return view('admin.materi.index', compact('materi'));
    }

    public function index(Request $request)
    {
        $materi = Materi::query();

        if (!empty(request('title'))) {
            $materi->where('judul', 'like', '%' . request('title') . '%');
        }

        if (!empty(request('tanggal_upload'))) {
            $materi->whereDate('tanggal_upload', request('tanggal_upload'));
        }

        if (!empty(request('nama_file'))) {
            $materi->where('nama_file', 'like', '%' . request('nama_file') . '%');
        }

        $materi->orderBy('created_at', 'desc');
        $materi = $materi->paginate(10); // Agar query tetap saat pagination

        return view('penulis.materi.index', compact('materi'));
    }


    public function create()
    {
        $materi = Materi::all();
        return view('penulis.materi.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'deskripsi' => 'required',
            'nama_file' => 'required|mimes:pdf,doc,docx,ppt,pptx|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Slug: jika ada slug dari input, pakai; jika tidak, buat dari judul
        $slug = $request->slug ?: Str::slug($request->judul);

        // Cek apakah slug sudah ada, kalau ada tambahkan angka di belakang
        $originalSlug = $slug;
        $count = 1;
        while (Materi::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $materi = new Materi();
        $materi->judul = $request->input('judul');
        $materi->deskripsi = $request->input('deskripsi');
        $materi->created_at = $request->input('created_at');
        $materi->slug = $slug;

        // Upload file
        if ($request->hasFile('nama_file')) {
            $file = $request->file('nama_file');
            $path = $file->store('materi', 'public'); // simpan di storage/app/public/materi
            $materi->nama_file = $path;
        }

        $materi->save();

        return redirect()->route('penulis.materi.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit($slug)
    {
        $materi = Materi::where('slug', $slug)->firstOrFail();
        return view('penulis.materi.edit', compact('materi'));
    }

    public function update(Request $request, $slug)
    {
        $materi = Materi::where('slug', $slug)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'deskripsi' => 'required',
            'nama_file' => 'nullable|mimes:pdf,doc,docx,ppt,pptx|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $materi->judul = $request->input('judul');
        $materi->deskripsi = $request->input('deskripsi');

        // Upload file
        if ($request->hasFile('nama_file')) {
            $file = $request->file('nama_file');
            $path = $file->store('materi', 'public'); // simpan di storage/app/public/materi
            $materi->nama_file = $path;
        }

        $materi->save();

        return redirect()->route('penulis.materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy($slug)
    {
        $materi = Materi::where('slug', $slug)->firstOrFail();
        Storage::disk('public')->delete($materi->nama_file);
        $materi->delete();
        return redirect()->route('penulis.materi.index')->with('success', 'Materi berhasil dihapus.');
    }
}
