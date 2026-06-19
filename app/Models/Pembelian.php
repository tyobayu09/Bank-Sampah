<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $fillable = ['siswa_id', 'produk_id', 'jumlah', 'total_harga'];

    public function siswa() {
        return $this->belongsTo(Siswa::class);
    }
    public function produk() {
        return $this->belongsTo(Produk::class);
    }
}