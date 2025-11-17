<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Izinkan mass assignment untuk ID
    protected $guarded = [];

    protected $fillable = [
        'id', // Tambahkan id ke fillable
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'jumlah_halaman',
        'kategori',
        'isbn',
        'status'
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'jumlah_halaman' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'Tersedia',
    ];

    // Nonaktifkan auto-increment untuk kontrol manual
    public $incrementing = false;
}