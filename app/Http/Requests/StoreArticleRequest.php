<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // Tambahkan logika otorisasi jika diperlukan, misalnya hanya penulis yang bisa membuat artikel
        return auth()->guard('penulis')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'category_id' => 'required|exists:categories,id',
           'title' => 'required|string|max:255|unique:articles,title',
            'desc' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => ['required', Rule::in(['pending'])], // Hanya menerima 'pending'
            'published_at' => 'nullable|date',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'category_id.required' => 'Kategori artikel wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'title.required' => 'Judul artikel wajib diisi.',
            'title.string' => 'Judul artikel harus berupa teks.',
            'title.unique' => 'Judul artikel sudah ada, silakan gunakan judul lain.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'desc.required' => 'Deskripsi singkat wajib diisi.',
            'desc.string' => 'Deskripsi singkat harus berupa teks.',
            'content.required' => 'Konten artikel wajib diisi.',
            'content.string' => 'Konten artikel harus berupa teks.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Gambar harus dalam format JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
            'status.required' => 'Status wajib diisi.',
            'status.in' => 'Status hanya boleh "pending".',
            'published_at.date' => 'Format tanggal tidak valid.',
        ];
    }
}