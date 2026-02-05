<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'aksi',
        'tabel',
        'record_id',
        'data_lama',
        'data_baru',
        'ip_address',
        'user_agent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByTabel($query, $tabel)
    {
        return $query->where('tabel', $tabel);
    }

    public function scopeByAksi($query, $aksi)
    {
        return $query->where('aksi', $aksi);
    }

    public function scopeRecent($query, $limit = 50)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function getAksiLabelAttribute()
    {
        $labels = [
            'create' => '<span class="badge bg-success">Tambah</span>',
            'update' => '<span class="badge bg-warning">Edit</span>',
            'delete' => '<span class="badge bg-danger">Hapus</span>',
            'login' => '<span class="badge bg-info">Login</span>',
            'logout' => '<span class="badge bg-secondary">Logout</span>',
            'download' => '<span class="badge bg-primary">Download</span>',
            'upload' => '<span class="badge bg-primary">Upload</span>',
        ];

        return $labels[$this->aksi] ?? '<span class="badge bg-secondary">' . ucfirst($this->aksi) . '</span>';
    }

    public static function catat($aksi, $tabel, $recordId = null, $dataLama = null, $dataBaru = null)
    {
        return self::create([
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'tabel' => $tabel,
            'record_id' => $recordId,
            'data_lama' => $dataLama ? json_encode($dataLama) : null,
            'data_baru' => $dataBaru ? json_encode($dataBaru) : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
