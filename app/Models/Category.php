<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
    // Nama tabel (opsional, jika sesuai konvensi Laravel)
    protected $table = 'categories';

    // Kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = ['name', 'slug', 'description'];

    // Relasi one-to-many dengan Article
    public function articles()
    {
        return $this->hasMany(Article::class, 'category_id', 'id');
    }

    // Relasi one-to-many dengan Penulis
    public function penulis()
    {
        return $this->hasMany(Penulis::class, 'category_id', 'id');
    }
}