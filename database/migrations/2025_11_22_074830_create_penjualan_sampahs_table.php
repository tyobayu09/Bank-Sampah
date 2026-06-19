<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('penjualan_sampahs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('jenis_sampah_id')->constrained('jenis_sampah');
        $table->string('nama_pengepul'); // Dijual ke siapa
        $table->decimal('berat', 10, 2); // Berapa KG dijual
        $table->decimal('harga_jual_per_kg', 15, 2); // Harga deal dengan pengepul
        $table->decimal('total_pendapatan', 15, 2); // Berat * Harga Jual
        $table->date('tanggal_jual');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan_sampahs');
    }
};
