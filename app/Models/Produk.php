<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';
    
    protected $fillable = [
        'nama_produk', 
        'harga', 
        'stok'
    ];

    // Relasi ke Pembelian (Siswa Belanja)
    public function pembelian()
    {
        return $this->hasMany(Pembelian::class);
    }

    // Relasi ke Restok (Admin Kulakan)
    // PENTING: Pastikan ini menggunakan RestokBarang
    public function restok()
    {
        return $this->hasMany(RestokBarang::class);
    }
}