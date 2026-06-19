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
    // GANTI NAMA TABEL DI SINI
    Schema::create('restok_barangs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('produk_id')->constrained('produks')->onDelete('cascade');
        $table->integer('jumlah');
        $table->decimal('harga_beli_satuan', 15, 2);
        $table->decimal('total_pengeluaran', 15, 2);
        $table->date('tanggal_belanja');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::dropIfExists('restok_barangs');
}
};
