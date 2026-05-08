<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\PembayaranDenda;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalBuku = Buku::count();
        
        // Stok Buku — dari tabel bukus (sum kolom stok)
        $stokBuku = Buku::sum('stok');
        
        // Buku Dipinjam — dari tabel peminjamans where status = "dipinjam" (count)
        $bukuDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        
        // Buku Tersedia — stok total dikurangi jumlah yang sedang dipinjam
        $bukuTersedia = $stokBuku - $bukuDipinjam;
        
        $totalDipinjam = $bukuDipinjam; // for Sub-label action buttons

        // Denda hari ini
        $dendaHariIni = PembayaranDenda::whereDate('created_at', today())
            ->sum('jumlah_bayar');

        // Denda bulan ini
        $dendaBulanIni = PembayaranDenda::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('jumlah_bayar');

        // Total denda belum lunas
        $dendaBelumLunas = Peminjaman::where('status_denda', '!=', 'lunas')
            ->where('denda', '>', 0)
            ->sum('sisa_denda');

        // Jumlah siswa yang masih punya denda
        $siswaBerdenda = Peminjaman::where('status_denda', '!=', 'lunas')
            ->where('denda', '>', 0)
            ->distinct('siswa_id')
            ->count('siswa_id');

        // Buku paling populer
        $bukuTerpopuler = Buku::withCount('peminjamans')
            ->orderBy('peminjamans_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalBuku',
            'stokBuku',
            'bukuDipinjam',
            'bukuTersedia',
            'totalDipinjam',
            'dendaHariIni',
            'dendaBulanIni',
            'dendaBelumLunas',
            'siswaBerdenda',
            'bukuTerpopuler'
        ));
    }
}
