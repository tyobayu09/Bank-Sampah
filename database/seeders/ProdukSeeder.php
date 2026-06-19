<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::create(['nama_produk' => 'Pulpen', 'harga' => 3000, 'stok' => 100]);
        Produk::create(['nama_produk' => 'Buku Tulis 38lbr', 'harga' => 5000, 'stok' => 100]);
        Produk::create(['nama_produk' => 'Penghapus', 'harga' => 1500, 'stok' => 100]);
        Produk::create(['nama_produk' => 'Penggaris', 'harga' => 2000, 'stok' => 100]);
    }
}