<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $adminId = $request->query('admin_id');
            
            $query = Transaksi::with(['admin', 'produk'])
                ->orderBy('created_at', 'desc');
            
            if ($adminId) {
                $query->where('fid_admin', $adminId);
            }
            
            $transaksis = $query->get()->map(function ($transaksi) {
                return [
                    'id'                  => $transaksi->transaction_number ?? $transaksi->id_transaksi,
                    'id_numeric'          => $transaksi->id_transaksi,
                    'transaction_number'  => $transaksi->transaction_number,
                    'tanggal_pembelian'   => $transaksi->tanggal_pembelian,
                    'total_harga'         => $transaksi->total_harga,
                    'total_keuntungan'    => $transaksi->total_keuntungan,
                    'admin_id'            => $transaksi->fid_admin,
                    'admin_nama'          => $transaksi->admin ? $transaksi->admin->username : null,
                    'produk_id'           => $transaksi->fid_produk,
                    'produk_nama'         => $transaksi->produk ? $transaksi->produk->nama_produk : null,
                    'customer_nama'       => $transaksi->customer_nama,
                    'customer_phone'      => $transaksi->customer_phone,
                    'customer_email'      => $transaksi->customer_email,
                    'detail'              => is_string($transaksi->detail) ? json_decode($transaksi->detail) : $transaksi->detail,
                    'created_at'          => $transaksi->created_at,
                    'updated_at'          => $transaksi->updated_at,
                ];
            });

            return response()->json($transaksis);
        } catch (\Exception $e) {
            Log::error('Error fetching transaksi: ' . $e->getMessage());
            return response()->json(['message' => 'Error', 'error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_id'              => 'required|exists:admin,id', 
            'total_harga'           => 'required|numeric|min:0',
            'items'                 => 'required|array|min:1',
            'items.*.produk_id'     => 'required|exists:produk,id_produk',
            'items.*.nama_produk'   => 'required|string',
            'items.*.qty'           => 'required|integer|min:1',
            'items.*.harga'         => 'required|numeric|min:0',
            'items.*.subtotal'      => 'required|numeric|min:0',
            'customer_nama'         => 'nullable|string|max:255',
            'customer_phone'        => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {

            // ambil nama kasir dari akun login
            $admin = Admin::where('id', $request->admin_id)->first();
            $namaKasir = $admin ? $admin->username : null;

            $totalKeuntungan = 0;
            $detailItems = [];
            $hasPO = false;

            foreach ($request->items as $item) {

                $produk = Produk::where('id_produk', $item['produk_id'])->first();

                if (!$produk) {
                    throw new \Exception("Produk ID {$item['produk_id']} tidak ditemukan.");
                }

                if ($produk->stok < $item['qty']) {
                    throw new \Exception("Stok {$produk->nama_produk} tidak cukup (Sisa: {$produk->stok}).");
                }

                if ($produk->estimasi === '7_hari_kerja') {
                    $hasPO = true;
                }

                $untung = ($produk->harga_jual - ($produk->modal ?? 0)) * $item['qty'];
                $totalKeuntungan += $untung;

                $produk->stok -= $item['qty'];
                $produk->save();

                $detailItems[] = [
                    'produk_id'    => $item['produk_id'],
                    'nama_produk'  => $produk->nama_produk,
                    'qty'          => $item['qty'],
                    'harga'        => $item['harga'],
                    'subtotal'     => $item['subtotal'],
                    'tipe_order'   => $produk->estimasi === '7_hari_kerja' ? 'PO_7_hari' : 'ready_stock',
                ];
            }

            if ($hasPO && (empty($request->customer_nama) || empty($request->customer_phone))) {
                throw new \Exception("Nama dan Nomor HP wajib diisi untuk item PO.");
            }

            $transactionNumber = rand(1000, 9999) . '-' . strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ'), 0, 4));

            $transaksi = Transaksi::create([
                'transaction_number' => $transactionNumber,
                'tanggal_pembelian'  => now()->toDateString(),
                'total_harga'        => $request->total_harga,
                'fid_admin'          => $request->admin_id,
                'fid_produk'         => $request->items[0]['produk_id'],
                'nama_kasir'         => $namaKasir,
                'nama_produk'        => $detailItems[0]['nama_produk'],
                'detail'             => json_encode($detailItems),
                'total_keuntungan'   => $totalKeuntungan,
                'customer_nama'      => $request->customer_nama,
                'customer_phone'     => $request->customer_phone,
                'customer_email'     => $request->customer_email,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil',
                'data'    => $transaksi
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function stats(Request $request)
    {
        try {
            $adminId = $request->query('admin_id');
            $query = Transaksi::query();
            
            if ($adminId) {
                $query->where('fid_admin', $adminId);
            }
            
            return response()->json([
                'total_transaksi'     => (clone $query)->count(),
                'total_pendapatan'    => (clone $query)->sum('total_harga'),
                'total_keuntungan'    => (clone $query)->sum('total_keuntungan'),
                'transaksi_hari_ini'  => (clone $query)->whereDate('tanggal_pembelian', today())->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $transaksi = Transaksi::where('transaction_number', $id)
                ->orWhere('id_transaksi', $id)
                ->firstOrFail();

            $transaksi->delete();
            return response()->json(['message' => 'Transaksi berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal hapus transaksi'], 500);
        }
    }
}