<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
protected $table = 'transaksi';
protected $fillable = ['siswa_id', 'jenis_sampah_id', 'berat', 'total_harga'];

// Relasi agar bisa mengambil data siswa
public function siswa()
{
    return $this->belongsTo(Siswa::class);
}

// Relasi agar bisa mengambil data jenis sampah
public function jenisSampah()
{
    return $this->belongsTo(JenisSampah::class);
}
}
