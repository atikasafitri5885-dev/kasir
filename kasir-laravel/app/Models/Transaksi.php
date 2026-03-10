<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'transaction_number',
        'tanggal_pembelian',
        'total_harga',
        'fid_admin',
        'fid_produk',
        'fid_member',
        'detail',
        'total_keuntungan',
        'customer_nama',  
        'customer_phone', 
        'customer_email',   
    ];

    /**
     * Casting kolom agar Laravel otomatis mengubah tipe data
     */
    protected $casts = [
        'total_harga'       => 'decimal:2',
        'total_keuntungan'  => 'decimal:2',
        'tanggal_pembelian' => 'date',
        // SANGAT PENTING: Mengubah JSON string menjadi Array secara otomatis
        // Jadi di Controller kamu tinggal pakai $trx->detail['nama_produk']
        'detail'            => 'array',  
    ];

    /**
     * Relasi ke model Admin (Kasir)
     * Pastikan kolom 'id' di tabel admin benar
     */
    public function admin()
    {
        // Saya tambahkan withDefault agar jika admin dihapus, program tidak error (crash)
        return $this->belongsTo(Admin::class, 'fid_admin', 'id')->withDefault([
            'username' => 'Sistem/Dihapus'
        ]);
    }

    /**
     * Relasi ke model Produk utama
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'fid_produk', 'id_produk')->withDefault([
            'nama_produk' => 'Produk Tidak Ada'
        ]);
    }
}