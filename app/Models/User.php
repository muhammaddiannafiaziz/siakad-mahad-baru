<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use Notifiable;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi ke Profil
    public function student() { return $this->hasOne(Student::class); }
    public function lecturer() { return $this->hasOne(Lecturer::class); }
    public function supervisor() { return $this->hasOne(Supervisor::class); }

    // Logika Akses Panel (Satpam Pintu)
    public function canAccessPanel(Panel $panel): bool
    {
        if (!$this->is_active) return false;

        if ($panel->getId() === 'admin') return $this->role_type === 'admin';
        if ($panel->getId() === 'santri') return $this->role_type === 'student';
        if ($panel->getId() === 'dosen') return $this->role_type === 'lecturer';
        if ($panel->getId() === 'pembina') return $this->role_type === 'supervisor';

        return false;
    }
}