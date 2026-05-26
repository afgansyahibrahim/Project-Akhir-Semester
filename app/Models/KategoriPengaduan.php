<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPengaduan extends Model
{
    use HasFactory;
    protected $illable = [
        'nama_kategori', 'deskripsi',
    ];
    protected $table = 'kategoripengaduan';
    //relasi ke tabel pengaduan
    public function pengaduan()
    {
        return $this->hasMany('pengaduan', 'kategori_id', 'id');
    }
}
