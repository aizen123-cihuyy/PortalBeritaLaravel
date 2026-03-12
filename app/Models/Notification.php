<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'article_id',
        'penulis_id',
        'title',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // Relasi (opsional)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function penulis()
    {
        return $this->belongsTo(Penulis::class);
    }

    // Scope kecil berguna
    public function scopeUnread($q)
    {
        return $q->where('is_read', false);
    }

    // Helper update status
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }
}
