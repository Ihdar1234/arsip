<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dokumen extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dokumen';

    protected $fillable = [
        'nama_file',
        'path',
        'ukuran',
        'ekstensi',
        'mime_type',
        'kategori',
        'tipe',
        'reference_id',
        'reference_type',
        'keterangan',
        'versi',
        'uploaded_by',
    ];

    public function reference()
    {
        return $this->morphTo();
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('nama_file', 'like', "%{$keyword}%")
              ->orWhere('keterangan', 'like', "%{$keyword}%");
        });
    }

    public function getUkuranFormattedAttribute()
    {
        $bytes = $this->ukuran;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getIconAttribute()
    {
        $icons = [
            'pdf' => 'file-pdf',
            'doc' => 'file-word',
            'docx' => 'file-word',
            'xls' => 'file-excel',
            'xlsx' => 'file-excel',
            'ppt' => 'file-powerpoint',
            'pptx' => 'file-powerpoint',
            'txt' => 'file-text',
            'jpg' => 'file-image',
            'jpeg' => 'file-image',
            'png' => 'file-image',
            'gif' => 'file-image',
        ];

        return $icons[strtolower($this->ekstensi)] ?? 'file';
    }

    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }

    public function getIsImageAttribute()
    {
        return in_array(strtolower($this->ekstensi), ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']);
    }

    public function getIsPdfAttribute()
    {
        return strtolower($this->ekstensi) === 'pdf';
    }
}
