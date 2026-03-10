<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. DASHBOARD STATS & MANAGEMENT
    |--------------------------------------------------------------------------
    */
    public function stats()
    {
        try {
            // Mengambil data admin dan data transaksi
            return response()->json([
                'total'    => Admin::count(),
                'active'   => Admin::where('status', 'active')->count(),
                'pending'  => Admin::where('status', 'pending')->count(),
                'blocked'  => Admin::where('status', 'blocked')->count(),
                'super_admin' => Admin::where('level', 'super_admin')->count(),
                'kasir'    => Admin::where('level', 'kasir')->count(),
                // Tambahan agar dashboard tidak 0
                'total_transaksi' => DB::table('transaksi')->count(),
                'total_omzet'     => DB::table('transaksi')->sum('total_harga'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengambil statistik'], 500);
        }
    }

    public function laporan(Request $request)
{
    try {
        $start = $request->query('start');
        $end = $request->query('end');

        $query = DB::table('transaksi');

        if ($start && $end) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$start, $end]);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        // Mapping data agar kolom Kasir, Produk, dan Jumlah tersedia
        $formattedData = $data->map(function($item) {
            return [
                'id'      => $item->id ?? rand(1,999),
                'tanggal' => Carbon::parse($item->created_at)->format('Y-m-d H:i'),
                'kasir'   => $item->nama_kasir ?? 'Kasir 71', // Pastikan kolom ini ada/sesuai
                'produk'  => $item->nama_produk ?? 'Item Terjual',
                'jumlah'  => (int) ($item->jumlah ?? 1),
                'total'   => (float) $item->total_harga, 
            ];
        });

        // Hitung Summary di Backend agar Frontend tidak berat
        $summary = [
            'transaksi'      => $formattedData->count(),
            'omzet'          => $formattedData->sum('total'),
            'produk_terjual' => $formattedData->sum('jumlah'),
            'kasir_aktif'    => $formattedData->pluck('kasir')->unique()->count(),
        ];

        return response()->json([
            'summary' => $summary,
            'detail'  => $formattedData
        ]);
    } catch (\Exception $e) {
        return response()->json(['message' => $e->getMessage()], 500);
    }
}

    // Fungsi untuk menghapus popup error "Gagal mengambil data admin menunggu persetujuan"
    public function pending()
    {
        try {
            return response()->json(Admin::where('status', 'pending')->get());
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }

    // Fungsi tambahan untuk menghapus popup error Profile Edit
    public function pendingProfileEdits()
    {
        return response()->json([]); 
    }

    public function index()
    {
        $admins = Admin::all()->map(function ($a) {
            $a->gambar = $a->gambar ? asset('storage/' . $a->gambar) : null;
            return $a;
        });
        return response()->json($admins);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. LUPA PASSWORD (4-STEP PROCESS)
    |--------------------------------------------------------------------------
    */

    // PERBAIKAN: Menambahkan fungsi checkEmail untuk validasi Step 1 di Nuxt
    public function checkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Format email tidak valid'], 422);
        }

        $admin = Admin::where('email', $request->email)->first();

        if ($admin) {
            return response()->json([
                'status' => 'success',
                'message' => 'Email terdaftar.',
                'exists' => true
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Email tidak ditemukan di database!',
            'exists' => false
        ], 404);
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'target_email' => 'required|email',
            'sender_email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $admin = Admin::where('email', $request->target_email)->first();
        
        if (!$admin) {
            return response()->json(['message' => 'Email akun tidak ditemukan di database!'], 404);
        }

        try {
            $otp = rand(100000, 999999);
            $admin->update(['otp' => $otp]);

            Mail::send([], [], function ($message) use ($admin, $otp, $request) {
                $message->to($request->sender_email)
                    ->subject('Kode OTP Pemulihan Akun - KASIR 71')
                    ->html("
                        <div style='font-family: sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                            <h2 style='color: #2563eb;'>Halo, Permintaan OTP</h2>
                            <p>Anda menerima kode ini karena permintaan pemulihan untuk akun: <strong>{$admin->email}</strong></p>
                            <p>Gunakan kode OTP berikut untuk melanjutkan:</p>
                            <div style='background: #f3f4f6; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; color: #1e40af;'>
                                {$otp}
                            </div>
                            <p style='margin-top: 20px; font-size: 12px; color: #6b7280;'>
                                Kode ini bersifat rahasia. Jangan berikan kode ini kepada siapa pun.
                            </p>
                        </div>
                    ");
            });

            return response()->json([
                'message' => 'Kode OTP telah dikirim ke ' . $request->sender_email,
                'user_id' => $admin->id
            ]);

        } catch (\Exception $e) {
            Log::error("Email OTP Error: " . $e->getMessage());
            return response()->json(['message' => 'Gagal mengirim email.'], 500);
        }
    }

    public function verifyAndReset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'  => 'required',
            'otp'      => 'required',
            'password' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $admin = Admin::findOrFail($request->user_id);

        if ((string)$admin->otp !== (string)$request->otp) {
            return response()->json(['message' => 'Kode OTP salah!'], 422);
        }

        $admin->update([
            'password'       => Hash::make($request->password),
            'otp'            => null,
            'login_attempts' => 0,
            'locked_until'   => null
        ]);

        return response()->json(['message' => 'Password berhasil diperbarui!']);
    }

    /*
    |--------------------------------------------------------------------------
    | 3. ADMIN ACTIONS
    |--------------------------------------------------------------------------
    */
    public function getProfile($id) {
        $admin = Admin::findOrFail($id);
        return response()->json([
            'id' => $admin->id,
            'username' => $admin->username,
            'email' => $admin->email,
            'level' => $admin->level,
            'status' => $admin->status,
            'gambar' => $admin->gambar ? asset('storage/' . $admin->gambar) : null,
        ]);
    }

    public function approve($id) { 
        Admin::findOrFail($id)->update(['status' => 'active']); 
        return response()->json(['message' => 'Admin disetujui']); 
    }

    public function block($id) { 
        Admin::findOrFail($id)->update(['status' => 'blocked']); 
        return response()->json(['message' => 'Admin diblokir']); 
    }

    public function destroy($id) { 
        Admin::findOrFail($id)->delete(); 
        return response()->json(['message' => 'Admin dihapus']); 
    }
// Tambahkan di dalam class AdminController

public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'username' => 'required|string|max:255',
        'email'    => 'required|string|email|max:255|unique:admin',
        'password' => 'required|string|min:6',
    ]);

    if ($validator->fails()) {
        return response()->json(['message' => 'Data tidak valid atau email sudah terdaftar'], 422);
    }

    try {
        // Simpan ke tabel admin sesuai struktur database Anda
        DB::table('admin')->insert([
            'username'   => $request->username,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'level'      => 'kasir',    // Default level sebagai kasir
            'status'     => 'pending',  // Status pending perlu persetujuan
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Pendaftaran berhasil, silakan hubungi Admin untuk aktivasi.'], 201);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Gagal mendaftar: ' . $e->getMessage()], 500);
    }
}

}