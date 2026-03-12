<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Penulis extends Authenticatable
{
    use Notifiable;

    protected $table = 'penulis'; // optional jika nama tabel sesuai konvensi

    protected $fillable = [
        'username',
        'nama_lengkap',
        'slug',
        'alamat',
        'foto',
        'password',
    ];
}
