<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'finding_id',
        'user_id',
        'role_dilamar',
        'pesan_motivasi',
        'portofolio_link',
        'status',
    ];

    public function finding()
    {
        return $this->belongsTo(Finding::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}