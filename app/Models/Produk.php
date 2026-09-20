<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['nama', 'kategori', 'harga', 'stok', 'deskripsi', 'gambar'];

    public function getStatusAttribute()
    {
        return $this->stok > 0 ? 'Ada' : 'Habis';
    }
}