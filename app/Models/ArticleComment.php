<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleComment extends Model
{
    use HasFactory;

    protected $table = 'article_comments';

    protected $fillable = [
        'article_id',
        'admin_id',
        'comment',
    ];

    // Relasi ke artikel
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }

    // Relasi ke admin (user)
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}