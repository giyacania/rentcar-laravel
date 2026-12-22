<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPelanggan = (int) DB::table('pelanggan')->count();
        $totalMobil = (int) DB::table('mobil')->count();
        $totalPetugas = (int) DB::table('petugas')->count();

        $rekapTransaksi = DB::table('transaksi_sewa')
            ->selectRaw('COUNT(*) AS total_transaksi, COALESCE(SUM(total_bayar), 0) AS total_pendapatan, COALESCE(AVG(total_bayar), 0) AS rata_rata_transaksi')
            ->first();

        $totalTransaksi = (int) ($rekapTransaksi->total_transaksi ?? 0);
        $totalPendapatan = (int) ($rekapTransaksi->total_pendapatan ?? 0);
        $rataRataTransaksi = (float) ($rekapTransaksi->rata_rata_transaksi ?? 0);

        $mobilTersedia = (int) DB::table('mobil')->where('status', 'Tersedia')->count();
        $mobilDisewa = (int) DB::table('mobil')->where('status', 'Disewa')->count();

        // INNER JOIN 4 tabel untuk menampilkan riwayat transaksi lengkap
        $transaksiTerbaru = DB::table('transaksi_sewa AS ts')
            ->join('pelanggan AS p', 'ts.pelanggan_id', '=', 'p.pelanggan_id')
            ->join('mobil AS m', 'ts.mobil_id', '=', 'm.mobil_id')
            ->join('petugas AS pt', 'ts.petugas_id', '=', 'pt.petugas_id')
            ->select([
                'ts.sewa_id',
                'ts.tgl_sewa',
                'ts.tgl_kembali',
                'ts.lama_sewa',
                'ts.total_bayar',
                'p.nama_pelanggan',
                'p.no_hp AS hp_pelanggan',
                'm.mobil_id',
                'm.plat_nomor',
                'm.merk',
                'm.model',
                'm.status AS status_mobil',
                'pt.nama_petugas',
            ])
            ->orderByDesc('ts.sewa_id')
            ->limit(10)
            ->get();

        // LEFT JOIN untuk menemukan mobil yang belum pernah disewa
        $mobilBelumPernahDisewa = DB::table('mobil AS m')
            ->leftJoin('transaksi_sewa AS ts', 'm.mobil_id', '=', 'ts.mobil_id')
            ->whereNull('ts.sewa_id')
            ->select([
                'm.mobil_id',
                'm.plat_nomor',
                'm.merk',
                'm.model',
                'm.tahun',
                'm.harga_sewa',
                'm.status',
            ])
            ->orderBy('m.merk')
            ->orderBy('m.model')
            ->get();

        // Peta transaksi terakhir per mobil untuk tombol "Selesai"
        $latestSewaByMobil = DB::table('transaksi_sewa')
            ->selectRaw('mobil_id, MAX(sewa_id) AS last_sewa_id')
            ->groupBy('mobil_id')
            ->pluck('last_sewa_id', 'mobil_id')
            ->all();

        return view('dashboard.index', compact(
            'totalPelanggan',
            'totalMobil',
            'totalPetugas',
            'totalTransaksi',
            'totalPendapatan',
            'rataRataTransaksi',
            'mobilTersedia',
            'mobilDisewa',
            'transaksiTerbaru',
            'mobilBelumPernahDisewa',
            'latestSewaByMobil',
        ));
    }
}
