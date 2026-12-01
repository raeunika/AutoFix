<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Montir extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'spesialisasi', 'no_hp', 'status', 'foto'];

    protected $casts = ['aktif' => 'boolean'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
