<?php

namespace App\Models;

use App\Support\SkillMatcher;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_kompetisi',
        'kategori',
        'judul_tim',
        'tahap_ide',
        'anggota_dibutuhkan',
        'anggota_terkumpul',
        'tenggat_pengajuan',
        'keterampilan',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'keterampilan' => 'array',
        'tenggat_pengajuan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function kuotaPenuh(): bool
    {
        return (int) $this->anggota_terkumpul >= (int) $this->anggota_dibutuhkan;
    }

    public function masihBisaDilamar(): bool
    {
        if ($this->status !== 'published' || $this->kuotaPenuh()) {
            return false;
        }

        if ($this->tenggat_pengajuan instanceof Carbon) {
            return ! $this->tenggat_pengajuan->copy()->endOfDay()->isPast();
        }

        return true;
    }

    public function peranTerbuka(): array
    {
        return collect($this->keterampilan ?? [])
            ->filter(fn ($item) => is_array($item) && ($item['status'] ?? 'Dibutuhkan') !== 'Terpenuhi')
            ->map(fn ($item) => trim((string) ($item['nama'] ?? '')))
            ->filter()
            ->values()
            ->all();
    }

    public function analisisKecocokan(?array $skillPengguna): array
    {
        return SkillMatcher::analisis($skillPengguna ?? [], $this->keterampilan ?? []);
    }
}