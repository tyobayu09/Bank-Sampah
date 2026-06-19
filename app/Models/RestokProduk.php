<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestokProduk extends Model
{
    use HasFactory;

    // Nama tabel di database (opsional, tapi baik untuk kejelasan)
    protected $table = 'restok_produks';

    /**
     * Kolom yang boleh diisi secara massal (Mass Assignment).
     * Sesuai dengan kolom yang ada di migrasi database.
     */
    protected $fillable = [
        'produk_id',          // ID barang yang dibeli
        'jumlah',             // Jumlah barang (pcs)
        'harga_beli_satuan',  // Harga kulakan per barang
        'total_pengeluaran',  // Total (jumlah * harga)
        'tanggal_belanja',    // Tanggal transaksi
    ];

    /**
     * Relasi ke Model Produk.
     * Setiap data restok pasti "milik" satu produk tertentu.
     * Ini memungkinkan kita memanggil: $restok->produk->nama_produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}