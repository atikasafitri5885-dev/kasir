<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (!Schema::hasTable('produk')) {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->string('nama_produk');
            $table->integer('stok');
            $table->decimal('modal', 10, 2)->nullable();
            $table->decimal('harga_jual', 10, 2);
            $table->decimal('keuntungan', 10, 2)->nullable();

            $table->unsignedBigInteger('fid_kategori');
            $table->foreign('fid_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onDelete('cascade');

            $table->string('gambar')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('ketersediaan')->default('tersedia');
            $table->string('estimasi')->nullable();
            
            $table->string('barcode')->unique()->index(); 
            
            $table->timestamps();
        });
    }
}



    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
