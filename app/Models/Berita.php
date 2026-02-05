<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berita';

    protected $fillable = [
        'kode',
        'judul',
        'lead',
        'isi',
        'kategori_id',
        'klasifikasi',
        'reporter_id',
        'kameramen',
        'narasumber',
        'jabatan_narasumber',
        'lokasi',
        'tgl_liputan',
        'tgl_tayang',
        'jam_tayang',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tgl_liputan' => 'date',
        'tgl_tayang' => 'date',
    ];

    public function kategori()
    {
     return $this->belongsTo(KategoriBerita::class, 'kategori_id', 'id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function videos()
    {
        return $this->morphMany(Video::class, 'reference');
    }

    public function dokumen()
    {
        return $this->morphMany(Dokumen::class, 'reference');
    }

    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByKategori($query, $kategoriId)
    {
        return $query->where('kategori_id', $kategoriId);
    }

    public function scopeByKlasifikasi($query, $klasifikasi)
    {
        return $query->where('klasifikasi', $klasifikasi);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
              ->orWhere('kode', 'like', "%{$keyword}%")
              ->orWhere('lead', 'like', "%{$keyword}%")
              ->orWhere('isi', 'like', "%{$keyword}%")
              ->orWhere('narasumber', 'like', "%{$keyword}%")
              ->orWhere('lokasi', 'like', "%{$keyword}%");
        });
    }

    public function scopeDateRange($query, $from, $to)
    {
        return $query->whereBetween('tgl_liputan', [$from, $to]);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->kode)) {
                $model->kode = 'BR-' . date('Ymd') . '-' . strtoupper(uniqid());
            }
        });
    }
}
