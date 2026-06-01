<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'pengaduan_id', 'tanggaltanggapan', 'tanggapan'];
    protected $table = 'tanggapan';

    // nilai balik relasi ke tabel pengaduan
    public function pengaduan()
    {
        return $this->belongsTo('pengaduan', 'pengaduan_id', 'id');
    }

    //nilai balik relasi ke tabel user
    public function user()
    {
        return $this->belongsTo('users', 'users_id', 'id');
    }
}