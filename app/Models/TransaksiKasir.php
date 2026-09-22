<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKasir extends Model
{
    protected $table = 'transaksi_kasir';

    protected $fillable = ['nomor_transaksi', 'nama_pembeli', 'metode_bayar', 'total', 'uang_dibayar', 'kembalian', 'admin_id'];

    public function detail()
    {
        return $this->hasMany(DetailTransaksiKasir::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}