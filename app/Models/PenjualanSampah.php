<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanSampah extends Model
{
    protected $table = 'penjualan_sampahs';
    
    // PERBAIKAN DI SINI: Tambahkan semua kolom yang ingin disimpan
    protected $fillable = [
        'jenis_sampah_id', // <-- PASTIKAN INI ADA
        'nama_pengepul',
        'berat',
        'harga_jual_per_kg',
        'total_pendapatan',
        'tanggal_jual',
    ];

    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class);
    }
}