<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'telepon',
        'jabatan',
        'foto',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function programs()
    {
        return $this->hasMany(Program::class, 'produser_id');
    }

    public function berita()
    {
        return $this->hasMany(Berita::class, 'reporter_id');
    }

    public function videos()
    {
        return $this->hasMany(Video::class, 'uploaded_by');
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'uploaded_by');
    }

    public function logs()
    {
        return $this->hasMany(Log::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
