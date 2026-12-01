<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    // Kalau nama tabelmu beda, ganti di sini
    protected $table = 'pengaturans';

    protected $fillable = [
        'nama_bengkel',
        'telepon',
        'alamat',
        'email_bengkel',
        'deskripsi',
        'logo',
        'jam_operasional',
        'notif_email_booking',
        'notif_whatsapp',
        'auto_confirm_antrean',
        'mode_maintenance',
    ];

    protected $casts = [
        'jam_operasional'      => 'array',
        'notif_email_booking'  => 'boolean',
        'notif_whatsapp'       => 'boolean',
        'auto_confirm_antrean' => 'boolean',
        'mode_maintenance'     => 'boolean',
    ];
}