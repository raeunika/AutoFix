<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;

#[Fillable(['name', 'email', 'phone', 'password', 'role', 'foto', 'alamat'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // dipakai di profil: $user->inisial  (contoh "Grace Uni" -> "GU")
    protected function inisial(): Attribute
    {
        return Attribute::get(fn () => collect(explode(' ', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode(''));
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'customer_id');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
}