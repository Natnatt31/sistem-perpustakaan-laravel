<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PembayaranDenda;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanDendaExport;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->query('periode', 'harian');
        $tanggal = $request->query('tanggal', date('Y-m-d'));
        $bulan = $request->query('bulan', date('m'));
        $tahun = $request->query('tahun', date('Y'));

        $query = PembayaranDenda::with(['peminjaman.siswa', 'peminjaman.buku']);

        if ($periode == 'harian') {
            $query->whereDate('created_at', $tanggal);
        } elseif ($periode == 'bulanan') {
            $query->whereMonth('created_at', $bulan)
                  ->whereYear('created_at', $tahun);
        } elseif ($periode == 'tahunan') {
            $query->whereYear('created_at', $tahun);
        }

        $data = $query->get();

        // Calculate summaries
        $totalPemasukan = $data->sum('jumlah_bayar');
        $totalTransaksi = $data->count();
        
        $outstandingPeminjaman = Peminjaman::where('denda', '>', 0)->where('sisa_denda', '>', 0)->get();
        $totalDendaBelumLunas = $outstandingPeminjaman->sum('sisa_denda');
        $jumlahSiswaBerdenda = $outstandingPeminjaman->pluck('siswa_id')->unique()->count();

        // Untuk Grafik (opsional) - kita kirimkan data raw supaya bisa diolah di blade via javascript
        $chartData = [];
        if ($periode == 'bulanan') {
            // Group by week of the month
            $chartData = $data->groupBy(function($item) {
                return 'Minggu ' . ceil($item->created_at->format('d') / 7);
            })->map(function($row) {
                return $row->sum('jumlah_bayar');
            });
        } elseif ($periode == 'tahunan') {
            // Group by month
            $chartData = $data->groupBy(function($item) {
                return $item->created_at->format('m'); // 01, 02..
            })->map(function($row) {
                return $row->sum('jumlah_bayar');
            });
            // translate month numbers to names for chart
            $newChartData = [];
            $months = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun','07'=>'Jul','08'=>'Agt','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'];
            foreach($months as $num => $name) {
                $newChartData[$name] = $chartData[$num] ?? 0;
            }
            $chartData = $newChartData;
        }

        return view('laporan.index', compact(
            'data', 'periode', 'tanggal', 'bulan', 'tahun',
            'totalPemasukan', 'totalTransaksi', 'totalDendaBelumLunas', 'jumlahSiswaBerdenda', 'chartData'
        ));
    }

    public function exportPdf(Request $request)
    {
        $periode = $request->query('periode', 'harian');
        $tanggal = $request->query('tanggal', date('Y-m-d'));
        $bulan = $request->query('bulan', date('m'));
        $tahun = $request->query('tahun', date('Y'));

        $query = PembayaranDenda::with(['peminjaman.siswa', 'peminjaman.buku']);

        if ($periode == 'harian') {
            $query->whereDate('created_at', $tanggal);
            $fileNameDate = $tanggal;
            $titlePeriode = "Tanggal: $tanggal";
        } elseif ($periode == 'bulanan') {
            $query->whereMonth('created_at', $bulan)
                  ->whereYear('created_at', $tahun);
            $fileNameDate = "$tahun-$bulan";
            $titlePeriode = "Bulan: $bulan Tahun: $tahun";
        } elseif ($periode == 'tahunan') {
            $query->whereYear('created_at', $tahun);
            $fileNameDate = $tahun;
            $titlePeriode = "Tahun: $tahun";
        }

        $data = $query->get();
        $totalPemasukan = $data->sum('jumlah_bayar');

        $pdf = Pdf::loadView('laporan.pdf', compact('data', 'periode', 'titlePeriode', 'totalPemasukan'));
        return $pdf->download("laporan-denda-{$periode}-{$fileNameDate}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $periode = $request->query('periode', 'harian');
        $tanggal = $request->query('tanggal', date('Y-m-d'));
        $bulan = $request->query('bulan', date('m'));
        $tahun = $request->query('tahun', date('Y'));

        $query = PembayaranDenda::with(['peminjaman.siswa', 'peminjaman.buku']);

        if ($periode == 'harian') {
            $query->whereDate('created_at', $tanggal);
            $fileNameDate = $tanggal;
        } elseif ($periode == 'bulanan') {
            $query->whereMonth('created_at', $bulan)
                  ->whereYear('created_at', $tahun);
            $fileNameDate = "$tahun-$bulan";
        } elseif ($periode == 'tahunan') {
            $query->whereYear('created_at', $tahun);
            $fileNameDate = $tahun;
        }

        $data = $query->get();

        return Excel::download(new LaporanDendaExport($data, $periode), "laporan-denda-{$periode}-{$fileNameDate}.xlsx");
    }
}
