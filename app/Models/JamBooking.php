<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class JamBooking extends Model
{
    protected $fillable = ['jam', 'kuota', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('aktif', true);
    }

    // "09:00:00" -> "09:00" (value input time di admin)
    public function getJamLabelAttribute(): string
    {
        return substr($this->jam, 0, 5);
    }

    // "09:00:00" -> "09.00" (format kolom bookings.waktu dari sisi pelanggan)
    public function getJamNilaiAttribute(): string
    {
        return self::keWaktu($this->jam);
    }

    // "14:30:00" -> "02:30 PM"
    public function getJamTampilAttribute(): string
    {
        return Carbon::createFromFormat('H:i:s', $this->jam)->format('h:i A');
    }

    // "14:30" / "14:30:00" -> "14.30"
    public static function keWaktu(string $jam): string
    {
        return str_replace(':', '.', substr($jam, 0, 5));
    }

    // "14.30" -> "14:30"
    public static function keInput(string $waktu): string
    {
        return str_replace('.', ':', substr($waktu, 0, 5));
    }

    // jumlah booking (tidak dibatalkan) di jam & tanggal ini; format lama/baru sama-sama dihitung
    public function terpakai(string $tanggal, ?int $kecualiId = null): int
    {
        return Booking::whereDate('tanggal', $tanggal)
            ->whereIn('waktu', [$this->jam_nilai, $this->jam_label])
            ->where('status', '!=', 'dibatalkan')
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->count();
    }

    public function penuh(string $tanggal, ?int $kecualiId = null): bool
    {
        return $this->terpakai($tanggal, $kecualiId) >= $this->kuota;
    }
}