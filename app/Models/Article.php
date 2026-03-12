<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'image',
        'desc',
        'content',
        'views',
        'status',
        'published_at',
        'penulis_id' // tambahkan ini
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($article) {
            
            if ($article->status === 'published' && is_null($article->published_at)) {
                $article->published_at = now(); // otomatis isi tanggal sekarang
            }
        });
    }


    // Kolom yang dianggap sebagai tanggal
    protected $dates = ['published_at'];

    // Relasi belongs-to dengan Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }


    public function comments()
    {
        return $this->hasMany(ArticleComment::class, 'article_id');
    }

    // Relasi belongs-to dengan Penulis
    public function penulis()
    {
        return $this->belongsTo(Penulis::class, 'penulis_id', 'id');
    }
}
