<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    // Tambahkan ini agar field bisa disimpan secara massal
    protected $fillable = [
        'date',
        'title',
        'link',
        'status',
        'category'
    ];
}