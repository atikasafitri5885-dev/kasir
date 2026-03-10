<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * LOGIN ADMIN & KASIR
     */
    public function login(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        // 2. Cari admin berdasarkan email
        $admin = Admin::where('email', $request->email)->first();

        // Cek apakah user ada
        if (!$admin) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        /**
         * 3. CEK BLOKIR OTOMATIS (Security Check)
         */
        if ($admin->level === 'kasir' && $admin->locked_until && Carbon::now()->lt($admin->locked_until)) {
            return response()->json([
                'message'           => 'Akun Anda terblokir. Silakan hubungi Super Admin.',
                'blocked'           => true
            ], 423);
        }

        // 4. Reset lock jika waktu blokir sudah lewat
        if ($admin->locked_until && Carbon::now()->gte($admin->locked_until)) {
            $admin->update([
                'login_attempts'    => 0,
                'locked_until'      => null,
                'last_failed_login' => null,
                'status'            => $admin->status === 'blocked' ? 'active' : $admin->status 
            ]);
        }

        /**
         * 5. VERIFIKASI PASSWORD (LOGIKA PESAN SISA PERCOBAAN)
         */
        if (!Hash::check($request->password, $admin->password)) {
            if ($admin->level === 'kasir') {
                $admin->increment('login_attempts');
                $admin->update(['last_failed_login' => Carbon::now()]);

                $attempts  = $admin->login_attempts;

                if ($attempts >= 3) {
                    // Percobaan ke-3: Langsung Blokir
                    $admin->update([
                        'locked_until' => Carbon::now()->addYears(10), // Blokir "selamanya" sampai dibuka manual
                        'status'       => 'blocked'
                    ]);

                    return response()->json([
                        'message' => 'Akun Anda terblokir. Silakan hubungi Super Admin.',
                        'blocked' => true
                    ], 423);
                }

                // Hitung sisa percobaan
                $remaining = 3 - $attempts;
                
                return response()->json([
                    'message'   => "Password salah. Sisa $remaining kali percobaan lagi.",
                    'attempts'  => $attempts,
                    'remaining' => $remaining
                ], 401);
            }
            
            if ($attempts >= 3) {
                    return response()->json([
                        'message'   => "Email atau password salah. Anda sudah salah {$attempts} kali. Akun akan terblokir jika salah {$remaining} kali lagi.",
                        'attempts'  => $attempts,
                        'remaining' => $remaining,
                        'warning'   => true
                    ], 401);
                }

            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        /**
         * 6. CEK STATUS AKTIVASI
         */
        if ($admin->status !== 'active') {
            $statusMsg = ($admin->status === 'pending') 
                ? 'Akun Anda masih dalam tahap review oleh Super Admin.' 
                : 'Akun Anda terblokir. Silakan hubungi Super Admin.';
            
            return response()->json(['message' => $statusMsg], 403);
        }

        /**
         * 7. LOGIN BERHASIL
         */
        $admin->update([
            'login_attempts'    => 0,
            'locked_until'      => null,
            'last_failed_login' => null
        ]);

        return response()->json([
            'message' => 'Login berhasil',
            'admin'   => [
                'id'        => $admin->id,
                'username'  => $admin->username,
                'email'     => $admin->email,
                'level'     => $admin->level,
                'status'    => $admin->status,
                'image_url' => $admin->image_url, 
            ]
        ], 200);
    }

    /**
     * REGISTER KASIR
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|unique:admin,username',
            'email'    => 'required|email|unique:admin,email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $admin = Admin::create([
            'username'       => $request->username,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'level'          => 'kasir',
            'status'         => 'pending',
            'login_attempts' => 0,
        ]);

        return response()->json([
            'message' => 'Pendaftaran berhasil. Silakan tunggu konfirmasi Admin.',
            'admin'   => $admin
        ], 201);
    }

    /**
     * LOGOUT
     */
    public function logout()
    {
        return response()->json(['message' => 'Berhasil keluar dari sistem']);
    }

    /**
     * UNBLOCK KASIR (Manual Action)
     */
    public function unblockUser($id)
    {
        $admin = Admin::findOrFail($id);

        $admin->update([
            'login_attempts'    => 0,
            'locked_until'      => null,
            'last_failed_login' => null,
            'status'            => 'active'
        ]);

        return response()->json(['message' => 'Blokir akun berhasil dibuka.']);
    }

    /**
     * GET BLOCKED USERS LIST
     */
    public function getBlockedUsers()
    {
        $blockedUsers = Admin::where('level', 'kasir')
            ->where(function ($query) {
                $query->where('status', 'blocked')
                    ->orWhere('locked_until', '>', Carbon::now());
            })
            ->get();

        return response()->json(['blocked_users' => $blockedUsers], 200);
    }
}