<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestokBarang extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama tabel baru
    protected $table = 'restok_barangs';

    protected $fillable = [
        'produk_id', 'jumlah', 'harga_beli_satuan', 
        'total_pengeluaran', 'tanggal_belanja'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}