<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $fillable = [
        'kategori',
        'jenis',
    ];

    public function buku()
    {
        // relasi benar: buku.kategori_id -> kategori.id
        return $this->hasMany(Buku::class, 'kategori_id', 'id');
    }
}
