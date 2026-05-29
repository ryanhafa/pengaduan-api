<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'kategori',
        'status',
        'foto',
        'lokasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function balasans()
    {
        return $this->hasMany(Balasan::class);
    }
}