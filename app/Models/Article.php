<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'judul',
        'ringkasan',
        'konten',
        'gambar',
        'tanggal_terbit',
    ];
}