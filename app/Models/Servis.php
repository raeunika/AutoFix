<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servis extends Model
{
    protected $table = 'servis';

    protected $fillable = ['nama', 'kategori', 'deskripsi', 'estimasi_menit', 'biaya_jasa', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function getEstimasiLabelAttribute(): string
    {
        if ($this->estimasi_menit >= 60 && $this->estimasi_menit % 60 === 0) {
            return ($this->estimasi_menit / 60) . ' ' . __('servis.satuan_jam');
        }

        return $this->estimasi_menit . ' ' . __('servis.satuan_menit');
    }
}