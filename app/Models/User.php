<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'program_studi',
        'angkatan',
        'bio',
        'keterampilan',
        'minat_kompetisi',
        'portofolio_url',
        'github_url',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'keterampilan' => 'array',
            'minat_kompetisi' => 'array',
        ];
    }

    public function findings()
    {
        return $this->hasMany(Finding::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function getKelengkapanProfilAttribute(): int
    {
        $skor = 20; // Akun dasar terdaftar (nama & email)
        if (!empty($this->program_studi)) $skor += 15;
        if (!empty($this->angkatan)) $skor += 10;
        if (!empty($this->bio)) $skor += 15;
        if (!empty($this->keterampilan) && count($this->keterampilan) > 0) $skor += 20;
        if (!empty($this->minat_kompetisi) && count($this->minat_kompetisi) > 0) $skor += 10;
        if (!empty($this->portofolio_url) || !empty($this->github_url)) $skor += 10;

        return min(100, $skor);
    }
}