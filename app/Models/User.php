<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const ROLE_ADMIN = 'admin';
    const ROLE_PETUGAS = 'petugas';
    const ROLE_PENGGUNA = 'pengguna';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'phone',
        'nip_nis',
        'kelas',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPetugas(): bool
    {
        return $this->role === self::ROLE_PETUGAS;
    }

    public function isPengguna(): bool
    {
        return $this->role === self::ROLE_PENGGUNA;
    }

    public function canManageUsers(): bool
    {
        return $this->isAdmin();
    }

    public function canManageSarpras(): bool
    {
        return $this->isAdmin();
    }

    public function canApprove(): bool
    {
        return $this->isAdmin() || $this->isPetugas();
    }

    public function canProcessReturn(): bool
    {
        return $this->isAdmin() || $this->isPetugas();
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function getRoleBadgeAttribute(): string
    {
        return match($this->role) {
            'admin' => '<span class="badge badge-admin">Admin</span>',
            'petugas' => '<span class="badge badge-petugas">Petugas</span>',
            'pengguna' => '<span class="badge badge-pengguna">Pengguna</span>',
            default => '<span class="badge">Unknown</span>',
        };
    }
}
