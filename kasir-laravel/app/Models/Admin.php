<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // Pastikan mengarah ke tabel 'admin' (tanpa s) sesuai database Anda
    protected $table = 'admin';

    protected $fillable = [
        'username',
        'email',
        'password',
        'level',          // 'super_admin', 'kasir'
        'status',         // 'active', 'pending', 'blocked'
        'gambar',
        
        // --- BARIS WAJIB DITAMBAHKAN ---
        'otp',            // Agar kolom OTP di database bisa diisi
        // ------------------------------

        // Fitur Edit Profile Approval
        'last_edit_request',
        'edit_request_status', // 'none', 'pending', 'approved', 'rejected'
        'pending_username',
        'pending_email',
        
        // Fitur Login Security
        'login_attempts',
        'locked_until',
        'last_failed_login',
        
        // Fitur Reset Password Request (3-step)
        'pending_password',
        'password_request_status', // 'none', 'pending', 'approved', 'rejected'
    ];

    protected $hidden = [
        'password',
        'pending_password', 
        'remember_token',
    ];

    /**
     * Casting kolom ke tipe data tertentu.
     */
    protected $casts = [
        'last_edit_request' => 'datetime',
        'locked_until'      => 'datetime',
        'last_failed_login' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    protected $appends = ['image_url'];

    /**
     * Accessor untuk mendapatkan URL lengkap gambar profil.
     */
    public function getImageUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }
        return null;
    }
}