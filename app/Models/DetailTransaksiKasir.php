<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksiKasir extends Model
{
    protected $table = 'detail_transaksi_kasir';

    protected $fillable = ['transaksi_kasir_id', 'sparepart_id', 'nama_sparepart', 'harga_satuan', 'qty', 'subtotal'];

    public function sparepart()
    {
        return $this->belongsTo(Produk::class, 'sparepart_id');
    }
}