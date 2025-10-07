<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $table = 'detail';
    protected $fillable = ['id_buku', 'stok', 'harga'];

    public function buku()
    {
        return $this->belongsTo(\App\Models\Buku::class, 'id_buku');
    }
}
