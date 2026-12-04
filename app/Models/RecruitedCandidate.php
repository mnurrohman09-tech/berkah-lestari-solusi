<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitedCandidate extends Model
{
    protected $fillable = [
        'nama_lengkap',
        'posisi',
        'departemen',
        'tanggal_direkrut',
        'status',
        'foto',
        'catatan',
    ];

    protected $casts = [
        'tanggal_direkrut' => 'date',
    ];
}