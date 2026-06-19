<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'jenis_sampah';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'nama_jenis', 
        'harga_per_kg', 
        'total_berat' // Kolom baru untuk stok gudang
    ];

    /**
     * Relasi ke tabel PenjualanSampah (Penjualan ke Pengepul).
     * Satu jenis sampah bisa memiliki banyak riwayat penjualan.
     */
    public function penjualan()
    {
        return $this->hasMany(PenjualanSampah::class);
    }

    /**
     * Relasi ke tabel Transaksi (Setoran Siswa).
     * Satu jenis sampah bisa memiliki banyak riwayat transaksi setoran.
     * (Penting untuk fitur validasi hapus data agar tidak error).
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}