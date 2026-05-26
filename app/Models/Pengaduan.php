<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;
    protected $fillable =['masyarakat_id', 'kategori_id', 'tanggalpengaduan', 'isilaporan', 'foto', 'status'];
    protected $table = 'pengaduan';
    //relasibalik relasi ke tabel Kategori Pengaduan
    Public function kategoripengaduan()
    {
        return $this->belongsTo('kategoripengaduan', 'kategori_id', 'id');
    }
    //relasi ke tanggapan
    public function tanggapan()
    {
        return $this->hasMany('tanggapan', 'pengaduan_id', 'id');
    }
    // Nilai balik relasi ke tabel user
    public function user()
    {
        return $this->belongsTo('users', 'masyarakat_id', 'id');
    }
}
