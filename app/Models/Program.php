<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'judul',
        'kategori_id',
        'jenis',
        'durasi',
        'tgl_produksi',
        'tgl_tayang',
        'jam_tayang',
        'produser_id',
        'deskripsi',
        'sinopsis',
        'tags',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tgl_produksi' => 'date',
        'tgl_tayang' => 'date',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriProgram::class, 'kategori_id');
    }

    public function produser()
    {
        return $this->belongsTo(User::class, 'produser_id');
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

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
              ->orWhere('kode', 'like', "%{$keyword}%")
              ->orWhere('deskripsi', 'like', "%{$keyword}%")
              ->orWhere('tags', 'like', "%{$keyword}%");
        });
    }

    public function scopeDateRange($query, $from, $to)
    {
        return $query->whereBetween('tgl_tayang', [$from, $to]);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->kode)) {
                $model->kode = 'PRG-' . date('Ymd') . '-' . strtoupper(uniqid());
            }
        });
    }
}
