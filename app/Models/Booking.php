<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'montir_id', 'tanggal', 'waktu',
        'plat_nomor', 'jenis_motor', 'keluhan', 'status',
        'tipe_layanan', 'alamat_layanan', 'status_jemput',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function montir(): BelongsTo
    {
        return $this->belongsTo(Montir::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // contoh: BK-0007
    protected function kodeBooking(): Attribute
    {
        return Attribute::get(fn () => 'BK-' . str_pad($this->id, 4, '0', STR_PAD_LEFT));
    }

    // gabungan tanggal + waktu sebagai Carbon
    protected function jadwal(): Attribute
    {
        return Attribute::get(fn () => Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->waktu));
    }

    // contoh: Vario 125 • L 1234 ABC
    protected function kendaraanNama(): Attribute
    {
        return Attribute::get(fn () => $this->jenis_motor . ' • ' . $this->plat_nomor);
    }

    // contoh: Home Service / Jemput Motor / Datang ke Bengkel (ikut bahasa aktif)
    protected function layananNama(): Attribute
    {
        return Attribute::get(fn () => __('booking.layanan_' . ($this->tipe_layanan ?: 'bengkel')));
    }
}