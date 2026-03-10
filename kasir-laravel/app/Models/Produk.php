<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'barcode', 
        'nama_produk',
        'stok',
        'modal',
        'harga_jual',
        'keuntungan',
        'fid_kategori',
        'gambar',
        'deskripsi',
        'ketersediaan',
        'estimasi',
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
        'modal'      => 'decimal:2',
        'keuntungan' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'fid_kategori', 'id_kategori');
    }

    // 🔥 AUTO GENERATE RANDOM BARCODE
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($produk) {
            if (empty($produk->barcode)) {
                $produk->barcode = self::generateRandomBarcode();
            }
        });
    }

    
    public static function generateRandomBarcode()
    {
        do {
            $prefix = 'KSR71'; 
            $random = str_pad(mt_rand(1, 999999999), 9, '0', STR_PAD_LEFT);
            $barcode = $prefix . $random;
        } while (self::where('barcode', $barcode)->exists());

        return $barcode;
    }
}
