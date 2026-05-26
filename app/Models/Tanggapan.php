<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    Use HasFactory;
    protected $fillable = ['users_id', 'pengaduan_id', 'tanggaltanggapan', 'tanggapan'];
    protected $table = 'tanggapan';
    //NIlai balik relasi ketabel pengaduan
    public function pengaduan()
    {
        return $this->belongsTo('pengaduan', 'pengaduan_id', 'id');
    }
    // Nilai balik relasi ke tabel user
    public function user()
    {
        return $this->belongsTo('users', 'users_id', 'id');
    }
}
