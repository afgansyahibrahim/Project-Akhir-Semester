<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- INI WAJIB DITAMBAHKAN
use Illuminate\Database\Eloquent\Model;

class KategoriPengaduan extends Model
{
    use HasFactory;

    // TYPO DIPERBAIKI (sebelumnya $illable, sekarang $fillable)
    protected $fillable = [
        'nama_kategori', 
        'deskripsi',
    ];
    
    protected $table = 'kategoripengaduan';
    
    // relasi ke tabel pengaduan
    public function pengaduan()
    {
        return $this->hasMany('pengaduan', 'kategori_id', 'id');
    }
}