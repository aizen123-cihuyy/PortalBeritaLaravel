<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;
    protected $table = 'materi';
    protected $fillable = [
        'slug',
        'judul',
        'deskripsi',
        'nama_file',
        'created_at',
        'updated_at',
    ];
}
