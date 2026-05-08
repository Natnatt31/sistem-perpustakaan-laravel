@extends('layouts.admin')

@section('title', 'Riwayat Pembayaran Denda')

@section('content')

<style>
    .table-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0px 18px 40px rgba(112, 144, 176, 0.12);
        padding: 24px;
        margin-bottom: 24px;
    }
    .page-action-bar h5 {
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }
    .table { border-collapse: separate; border-spacing: 0; }
    .table thead th {
        background: #F4F7FE;
        color: #A3AED0;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        border: none;
        padding: 14px 16px;
    }
    .table tbody td {
        border: none;
        border-bottom: 1px solid #F4F7FE;
        padding: 14px 16px;
        vertical-align: middle;
        color: #2B3674;
        font-size: 14px;
    }
</style>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="table-card h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i> Info Peminjaman</h5>
            <hr>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Siswa:</span>
                <strong>{{ $peminjaman->siswa->nama ?? '-' }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Buku:</span>
                <strong>{{ $peminjaman->buku->judul ?? '-' }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Status Denda:</span>
                @if($peminjaman->status_denda == 'belum_bayar')
                    <span class="badge bg-danger rounded-pill">Belum Bayar</span>
                @elseif($peminjaman->status_denda == 'cicilan')
                    <span class="badge bg-warning text-dark rounded-pill">Cicilan</span>
                @else
                    <span class="badge bg-success rounded-pill">Lunas</span>
                @endif
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Total Denda:</span>
                <strong class="text-dark">Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Terbayar:</span>
                <strong class="text-success">Rp {{ number_format($peminjaman->denda_terbayar, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mt-3 pt-2" style="border-top:1px dashed #eee;">
                <span class="fw-bold text-dark">Sisa Denda:</span>
                <strong class="text-danger fs-5">Rp {{ number_format($peminjaman->sisa_denda, 0, ',', '.') }}</strong>
            </div>
            
            <div class="mt-4">
                <a href="/perpustakaan/peminjaman" class="btn btn-light w-100 fw-bold">Kembali</a>
            </div>
        </div>
    </div>
    <div class="col-md-7 mb-4">
        <div class="table-card h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Pembayaran</h5>
            <hr>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jml Bayar</th>
                            <th>Sisa</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayats as $riwayat)
                        <tr>
                            <td>{{ $riwayat->created_at->format('d M Y H:i') }}</td>
                            <td class="text-success fw-bold">Rp {{ number_format($riwayat->jumlah_bayar, 0, ',', '.') }}</td>
                            <td class="text-danger fw-bold">Rp {{ number_format($riwayat->sisa_denda, 0, ',', '.') }}</td>
                            <td>
                                @if($riwayat->jenis == 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark">Cicilan</span>
                                @endif
                            </td>
                            <td>{{ $riwayat->keterangan ?? '-' }}</td>
                            <td>{{ $riwayat->user->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada riwayat pembayaran denda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
