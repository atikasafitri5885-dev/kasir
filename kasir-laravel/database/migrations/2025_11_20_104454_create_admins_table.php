<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('admin', function (Blueprint $table) {
        $table->id();
        $table->string('email')->unique();
        $table->string('username');
        $table->string('password');
        $table->string('gambar')->nullable();
        $table->enum('level', ['super_admin', 'kasir'])->default('kasir');
        $table->enum('status', ['pending', 'active', 'blocked'])->default('pending'); // Tambah ini
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};
