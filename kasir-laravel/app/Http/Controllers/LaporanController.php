<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        try {
            $start = $request->start ?? date('Y-m-d', strtotime('-30 days'));
            $end = $request->end ?? date('Y-m-d');

            // PERBAIKAN: Tambahkan with('produk') agar nama produk bisa diambil dari tabel produk
            $transaksi = Transaksi::with(['admin', 'produk'])
                ->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();

            $summary = [
                'transaksi'     => $transaksi->count(),
                'omzet'         => $transaksi->sum('total_harga'),
                'produk_terjual'=> 0,
                'kasir_aktif'   => $transaksi->groupBy('fid_admin')->count(),
            ];
            
            $detail = [];
            foreach ($transaksi as $trx) {
                // Karena di Model sudah pakai casts array, tidak perlu json_decode lagi
                $trs_detail = $trx->detail; 
                if (!$trs_detail) continue;

                // Ambil nama kasir dari relasi (bukan statis)
                $namaKasir = $trx->admin ? $trx->admin->username : 'Admin';

                if (isset($trs_detail[0])) { // Array
                    foreach ($trs_detail as $item) {
                        $detail[] = [
                            'id'      => $trx->id_transaksi,
                            'tanggal' => $trx->created_at->format('d/m/Y H:i'),
                            'kasir'   => $namaKasir,
                            // PERBAIKAN: Ambil nama_produk dari tabel produk, jika tidak ada baru cek JSON
                            'produk'  => $trx->produk->nama_produk ?? ($item['nama_produk'] ?? $item['produk'] ?? 'Produk'),
                            'jumlah'  => $item['qty'] ?? $item['jumlah'] ?? 0,
                            'total'   => $item['subtotal'] ?? 0,
                        ];
                        $summary['produk_terjual'] += (int) ($item['qty'] ?? $item['jumlah'] ?? 0);
                    }
                } else { // Object/single
                    $detail[] = [
                        'id'      => $trx->id_transaksi,
                        'tanggal' => $trx->created_at->format('d/m/Y H:i'),
                        'kasir'   => $namaKasir,
                        'produk'  => $trx->produk->nama_produk ?? ($trs_detail['nama_produk'] ?? $trs_detail['produk'] ?? 'Produk'),
                        'jumlah'  => $trs_detail['qty'] ?? $trs_detail['jumlah'] ?? 0,
                        'total'   => $trs_detail['subtotal'] ?? 0,
                    ];
                    $summary['produk_terjual'] += (int) ($trs_detail['qty'] ?? $trs_detail['jumlah'] ?? 0);
                }
            }

            return response()->json([
                'summary' => $summary,
                'detail' => $detail
            ]);
        } catch (\Exception $e) {
            Log::error('Error laporan: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $start = $request->start ?? date('Y-m-d', strtotime('-30 days'));
            $end = $request->end ?? date('Y-m-d');

            // PERBAIKAN: Tambahkan with('produk')
            $transaksi = Transaksi::with(['admin', 'produk'])
                ->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();

            $rows = [];
            foreach ($transaksi as $trx) {
                $trs_detail = $trx->detail;
                if (!$trs_detail) continue;

                $namaKasir = $trx->admin ? $trx->admin->username : 'Admin';

                if (isset($trs_detail[0])) {
                    foreach($trs_detail as $item) {
                        $rows[] = [
                            $trx->created_at->format('d/m/Y H:i'),
                            $namaKasir,
                            $trx->produk->nama_produk ?? ($item['nama_produk'] ?? $item['produk'] ?? 'Produk'),
                            $item['qty'] ?? $item['jumlah'] ?? 0,
                            $item['subtotal'] ?? 0
                        ];
                    }
                } else {
                    $rows[] = [
                        $trx->created_at->format('d/m/Y H:i'),
                        $namaKasir,
                        $trx->produk->nama_produk ?? ($trs_detail['nama_produk'] ?? $trs_detail['produk'] ?? 'Produk'),
                        $trs_detail['qty'] ?? $trs_detail['jumlah'] ?? 0,
                        $trs_detail['subtotal'] ?? 0
                    ];
                }
            }

            $filename = "laporan_{$start}_to_{$end}.csv";
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function() use ($rows) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Tanggal', 'Kasir', 'Produk', 'Jumlah', 'Total']);
                foreach ($rows as $row) {
                    fputcsv($file, $row);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Error export laporan: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}