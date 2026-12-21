<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nomor_hp',
        'role',
        'admin_type',
        'status_akun',
    ];

    /**
     * Kolom yang disembunyikan saat data pengguna diserialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe data atribut pengguna.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Daftar kos milik pengguna.
     */
    public function kos()
    {
        return $this->hasMany(Kos::class, 'id_pemilik');
    }

    /**
     * Daftar kos favorit milik pencari.
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'user_id');
    }

    /**
     * Daftar notifikasi milik pengguna.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'id_user');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdminOrSuperAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isPencari(): bool
    {
        return $this->role === 'pencari';
    }
}