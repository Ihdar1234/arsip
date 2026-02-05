<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBerita extends Model
{
    use HasFactory;

   protected $table = 'kategori_berita';
    
    // Jika kolom 'id' adalah primary key (sudah benar sesuai gambar)
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'warna',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function berita()
    {
        return $this->hasMany(Berita::class, 'kategori_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')->orderBy('nama');
    }
}
