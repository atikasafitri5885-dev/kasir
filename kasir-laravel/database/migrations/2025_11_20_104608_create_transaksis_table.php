<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transaksi')) {
            Schema::create('transaksi', function (Blueprint $table) {
                $table->id('id_transaksi');
                $table->date('tanggal_pembelian');
                $table->decimal('total_harga', 10, 2);
                $table->unsignedBigInteger('fid_admin');
                $table->unsignedBigInteger('fid_produk');
                $table->bigInteger('fid_member')->nullable();
                $table->text('detail')->nullable();
                $table->decimal('total_keuntungan', 10, 2);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
