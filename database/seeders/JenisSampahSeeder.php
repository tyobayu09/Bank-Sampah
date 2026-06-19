<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisSampah;

class JenisSampahSeeder extends Seeder
{
    public function run(): void
    {
        JenisSampah::create(['nama_jenis' => 'Plastik', 'harga_per_kg' => 2000]);
        JenisSampah::create(['nama_jenis' => 'Kertas', 'harga_per_kg' => 1500]);
        JenisSampah::create(['nama_jenis' => 'Logam', 'harga_per_kg' => 3000]);
        JenisSampah::create(['nama_jenis' => 'Botol Kaca', 'harga_per_kg' => 500]);
    }
}