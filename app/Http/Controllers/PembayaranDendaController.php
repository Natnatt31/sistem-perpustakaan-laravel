<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Peminjaman;
use App\Models\PembayaranDenda;
use Illuminate\Support\Facades\Auth;

class PembayaranDendaController extends Controller
{
    public function store(Request $request, $peminjaman_id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|integer|min:1',
            'keterangan'   => 'nullable|string|max:255',
        ]);

        $peminjaman = Peminjaman::findOrFail($peminjaman_id);

        // FIX: Hitung sisa denda yang sebenarnya
        // Jika sisa_denda = 0 tapi denda > 0, 
        // berarti sisa_denda belum pernah diisi -> gunakan denda
        $sisaDendaAktual = $peminjaman->sisa_denda > 0 
            ? $peminjaman->sisa_denda 
            : ($peminjaman->denda - $peminjaman->denda_terbayar);

        // Pastikan tidak negatif
        if ($sisaDendaAktual < 0) $sisaDendaAktual = 0;

        // Validasi jumlah bayar
        if ($request->jumlah_bayar > $sisaDendaAktual) {
            return redirect()->back()
                ->with('error', 
                    'Jumlah bayar melebihi sisa denda! ' .
                    'Sisa denda: Rp ' . 
                    number_format($sisaDendaAktual, 0, ',', '.'));
        }

        // Hitung sisa setelah bayar
        $sisaSetelahBayar = $sisaDendaAktual - $request->jumlah_bayar;
        $jenis = $sisaSetelahBayar == 0 ? 'lunas' : 'cicilan';

        // Simpan riwayat pembayaran
        PembayaranDenda::create([
            'peminjaman_id' => $peminjaman_id,
            'jumlah_bayar'  => $request->jumlah_bayar,
            'sisa_denda'    => $sisaSetelahBayar,
            'jenis'         => $jenis,
            'keterangan'    => $request->keterangan,
            'user_id'       => Auth::id(),
        ]);

        // Update kolom peminjaman
        $peminjaman->denda_terbayar = $peminjaman->denda_terbayar 
            + $request->jumlah_bayar;
        $peminjaman->sisa_denda     = $sisaSetelahBayar;
        $peminjaman->status_denda   = $jenis;
        $peminjaman->save();

        $pesan = $jenis == 'lunas'
            ? 'Denda berhasil dilunasi!'
            : 'Pembayaran cicilan berhasil! Sisa denda: Rp ' .
              number_format($sisaSetelahBayar, 0, ',', '.');

        return redirect()->back()->with('success', $pesan);
    }

    public function index($peminjaman_id)
    {
        $peminjaman = Peminjaman::with(['siswa', 'buku'])->findOrFail($peminjaman_id);
        $riwayats = PembayaranDenda::where('peminjaman_id', $peminjaman_id)
                        ->with('user')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('pembayaran_dendas.riwayat', compact('peminjaman', 'riwayats'));
    }
}
