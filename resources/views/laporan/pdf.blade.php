<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Denda {{ ucfirst($periode) }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; }
        .header p { margin: 5px 0 0 0; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; }
        .table th { background-color: #f4f4f4; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-box { font-weight: bold; font-size: 14px; text-align: right; padding: 10px; border: 1px solid #ddd; background-color: #f4f4f4; }
        .footer { margin-top: 50px; text-align: right; }
        .footer p { margin-bottom: 80px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PERPUSTAKAAN SEKOLAH</h2>
        <p>Laporan Rekapitulasi Pemasukan Denda Keterlambatan</p>
        <p><strong>Periode {{ ucfirst($periode) }}</strong> ({{ $titlePeriode }})</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Judul Buku</th>
                <th>Lama Telat / Total Denda</th>
                <th>Nominal Bayar</th>
                <th>Sisa Denda</th>
                <th>Status / Jenis</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $k => $item)
            <tr>
                <td class="text-center">{{ $k+1 }}</td>
                <td class="text-center">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $item->peminjaman->siswa->nama ?? '-' }}</td>
                <td>{{ $item->peminjaman->buku->judul ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->peminjaman->denda, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->sisa_denda, 0, ',', '.') }}</td>
                <td class="text-center">{{ ucfirst($item->peminjaman->status_denda) }} ({{ ucfirst($item->jenis) }})</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data pembayaran denda pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Pemasukan Denda: Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>( ______________________ )</strong><br>Admin Perpustakaan</p>
    </div>
</body>
</html>
