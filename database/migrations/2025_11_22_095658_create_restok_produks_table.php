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
        Schema::create('restok_produks', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel produk
            $table->foreignId('produk_id')->constrained('produks')->onDelete('cascade');
            
            $table->integer('jumlah'); // Jumlah barang yang dibeli
            $table->decimal('harga_beli_satuan', 15, 2); // Harga modal per item
            $table->decimal('total_pengeluaran', 15, 2); // Total uang keluar
            $table->date('tanggal_belanja');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restok_produks');
    }
};
