<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // READ - Tampilkan semua data
    public function index(Request $request)
    {
        // Card info stats
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalDenda    = Peminjaman::sum('denda');

        // Query dasar dengan eager loading
        $query = Peminjaman::with(['siswa', 'buku', 'user']);

        // Filter berdenda
        $filter = $request->query('filter');
        if ($filter === 'berdenda') {
            $query->where('denda', '>', 0);
        }

        $peminjamans = $query->get();

        // Ambil nilai denda_per_hari dari settings, fallback ke 1000
        $dendaPerHari = DB::table('settings')->where('key', 'denda_per_hari')->value('value') ?? 1000;

        return view('peminjamans.index', compact(
            'peminjamans',
            'totalDipinjam',
            'totalDenda',
            'dendaPerHari',
            'filter'
        ));
    }

    // UPDATE - Ubah nilai denda per hari
    public function updateDendaPerHari(Request $request)
    {
        $request->validate([
            'denda_per_hari' => 'required|integer|min:0',
        ]);

        $nilai = (int) $request->denda_per_hari;

        // Simpan nilai baru ke settings
        DB::table('settings')->updateOrInsert(
            ['key' => 'denda_per_hari'],
            ['value' => $nilai, 'updated_at' => now()]
        );

        // Update denda semua peminjaman yang masih "dipinjam" dan sudah lewat tenggat
        $peminjamans = Peminjaman::where('status', 'dipinjam')->get();
        $today = Carbon::today();
        foreach ($peminjamans as $p) {
            $tenggatDate = Carbon::parse($p->tenggat_kembali);
            if ($today->greaterThan($tenggatDate)) {
                $hariTelat = abs($tenggatDate->diffInDays($today));
                $p->denda = $hariTelat * $nilai;
                $p->save();
            } else {
                if ($p->denda > 0) {
                    $p->denda = 0;
                    $p->save();
                }
            }
        }

        return redirect('/perpustakaan/peminjaman')
            ->with('success', "Denda per hari berhasil diubah menjadi Rp " . number_format($nilai, 0, ',', '.') . "/hari.");
    }

    // CREATE - Form tambah data
    public function create()
    {
        $siswas = Siswa::all();
        $bukus = Buku::where('stok', '>', 0)->get();
        return view('peminjamans.add', compact('siswas', 'bukus'));
    }

    // CREATE - Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'      => 'required',
            'buku_id'       => 'required',
            'tanggal_pinjam'=> 'required|date',
            'durasi_pinjam' => 'required|integer|min:1',
            'status'        => 'required',
        ]);

        // Hitung tenggat otomatis dari tanggal pinjam + durasi
        $tanggalPinjam  = Carbon::parse($request->tanggal_pinjam);
        $durasi         = (int) $request->durasi_pinjam;
        $tenggat        = $tanggalPinjam->copy()->addDays($durasi)->toDateString();

        $data = [
            'siswa_id'       => $request->siswa_id,
            'buku_id'        => $request->buku_id,
            'user_id'        => Auth::id() ?? 1,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'durasi_pinjam'  => $durasi,
            'tenggat_kembali'=> $tenggat,
            'tanggal_kembali'=> null,
            'status'         => $request->status,
            'denda'          => 0,
            'sisa_denda'     => 0,
            'denda_terbayar' => 0,
            'status_denda'   => 'belum_bayar',
        ];

        Peminjaman::create($data);

        // Kurangi stok buku
        if ($request->status == 'dipinjam') {
            $buku = Buku::find($request->buku_id);
            if ($buku) {
                $buku->stok -= 1;
                $buku->save();
            }
        }

        return redirect('/perpustakaan/peminjaman')->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    // UPDATE - Form edit data
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $siswas = Siswa::all();
        $bukus = Buku::all();
        return view('peminjamans.edit', compact('peminjaman', 'siswas', 'bukus'));
    }

    // UPDATE - Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id'       => 'required',
            'buku_id'        => 'required',
            'tanggal_pinjam' => 'required|date',
            'durasi_pinjam'  => 'required|integer|min:1',
            'tanggal_kembali'=> 'nullable|date',
            'status'         => 'required',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $oldStatus  = $peminjaman->status;
        $newStatus  = $request->status;

        // Hitung ulang tenggat berdasarkan durasi terbaru
        $tanggalPinjam  = Carbon::parse($request->tanggal_pinjam);
        $durasi         = (int) $request->durasi_pinjam;
        $tenggat        = $tanggalPinjam->copy()->addDays($durasi)->toDateString();

        // Hitung denda jika dikembalikan
        $denda = $peminjaman->denda;
        $tanggalKembali = $request->tanggal_kembali;

        if ($newStatus == 'dikembalikan') {
            if (!$tanggalKembali) {
                $tanggalKembali = Carbon::today()->toDateString();
            }
            
            $tenggatDate  = Carbon::parse($tenggat);
            $kembaliDate  = Carbon::parse($tanggalKembali);

            if ($kembaliDate->greaterThan($tenggatDate)) {
                $hariTelat = abs($tenggatDate->diffInDays($kembaliDate));
                $dendaPerHari = DB::table('settings')->where('key', 'denda_per_hari')->value('value') ?? 1000;
                $denda = $hariTelat * $dendaPerHari;
            } else {
                $denda = 0;
            }
        }

        $denda_terbayar = $peminjaman->denda_terbayar ?? 0;
        $sisa_denda = max(0, $denda - $denda_terbayar);
        
        if ($sisa_denda == 0) {
            $status_denda = ($denda > 0) ? 'lunas' : 'belum_bayar';
        } else {
            $status_denda = ($denda_terbayar > 0) ? 'cicilan' : 'belum_bayar';
        }

        $peminjaman->update([
            'siswa_id'        => $request->siswa_id,
            'buku_id'         => $request->buku_id,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'durasi_pinjam'   => $durasi,
            'tenggat_kembali' => $tenggat,
            'tanggal_kembali' => $tanggalKembali,
            'status'          => $newStatus,
            'denda'           => $denda,
            'sisa_denda'      => $sisa_denda,
            'status_denda'    => $status_denda,
        ]);

        // Update stok buku
        $buku = Buku::find($request->buku_id);
        if ($buku) {
            if ($oldStatus == 'dipinjam' && $newStatus == 'dikembalikan') {
                $buku->stok += 1;
                $buku->save();
            } elseif ($oldStatus == 'dikembalikan' && $newStatus == 'dipinjam') {
                $buku->stok -= 1;
                $buku->save();
            }
        }

        return redirect('/perpustakaan/peminjaman')->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    // DELETE - Hapus data
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Kembalikan stok buku jika status dipinjam
        if ($peminjaman->status == 'dipinjam') {
            $buku = Buku::find($peminjaman->buku_id);
            if ($buku) {
                $buku->stok += 1;
                $buku->save();
            }
        }

        $peminjaman->delete();
        return redirect('/perpustakaan/peminjaman')->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function fixSisaDenda()
    {
        $fixed = 0;

        $peminjamans = Peminjaman::where('denda', '>', 0)->get();

        foreach ($peminjamans as $p) {
            // Hitung sisa denda yang benar
            $sisaBenar = $p->denda - ($p->denda_terbayar ?? 0);
            if ($sisaBenar < 0) $sisaBenar = 0;

            // Perbaiki jika sisa_denda tidak sesuai
            if ($p->sisa_denda != $sisaBenar) {
                $p->sisa_denda  = $sisaBenar;
                $p->status_denda = $sisaBenar == 0 ? 'lunas' : 
                    (($p->denda_terbayar > 0) ? 'cicilan' : 'belum_bayar');
                $p->save();
                $fixed++;
            }
        }

        return redirect('/perpustakaan/peminjaman')
            ->with('success', 
                $fixed . ' data berhasil diperbaiki!');
    }
}
