<?php

namespace App\Exports;

use App\Models\PembayaranDenda;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanDendaExport implements FromCollection, WithHeadings, WithTitle, WithMapping
{
    protected $data;
    protected $periode;

    public function __construct($data, $periode)
    {
        $this->data = $data;
        $this->periode = $periode;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Siswa',
            'Buku',
            'Total Denda',
            'Dibayar',
            'Sisa Denda',
            'Status',
            'Jenis'
        ];
    }
    
    public function map($pembayaran): array
    {
        static $no = 1;
        return [
            $no++,
            $pembayaran->created_at->format('Y-m-d H:i:s'),
            $pembayaran->peminjaman->siswa->nama ?? '-',
            $pembayaran->peminjaman->buku->judul ?? '-',
            $pembayaran->peminjaman->denda,
            $pembayaran->jumlah_bayar,
            $pembayaran->sisa_denda,
            $pembayaran->peminjaman->status_denda,
            $pembayaran->jenis
        ];
    }

    public function title(): string
    {
        return 'Laporan Denda ' . ucfirst($this->periode);
    }
}
