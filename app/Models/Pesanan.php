<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan', 'user_id', 'nama_penerima', 'no_telepon', 'alamat',
        'total', 'status', 'kurir', 'layanan', 'ongkir', 'tujuan_id',
    ];

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRouteKeyName(): string
    {
        return 'kode_pesanan';
    }

    // ---- dua method baru di bawah ini ----

    public function getRingkasanProdukAttribute(): string
    {
        return $this->detail
            ->map(fn ($d) => $d->nama_produk . ' (' . $d->qty . 'x)')
            ->implode(', ');
    }

    public function getStatusLabelAttribute(): string
    {
        return Str::headline($this->status);
    }
}