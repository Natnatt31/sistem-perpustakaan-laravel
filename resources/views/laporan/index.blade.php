@extends('layouts.admin')

@section('title', 'Laporan Denda')

@section('content')

<style>
    .card-summary {
        border-radius: 15px;
        color: #fff;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    .card-table {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .filter-container {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Laporan Pembayaran Denda</h3>
    <div>
        <a href="{{ route('laporan.exportPdf', request()->all()) }}" class="btn btn-danger fw-bold shadow-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
        <a href="{{ route('laporan.exportExcel', request()->all()) }}" class="btn btn-success fw-bold shadow-sm ms-2">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </div>
</div>

<div class="filter-container">
    <form action="{{ route('laporan.index') }}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold">Periode Laporan</label>
                <select name="periode" id="periode" class="form-select" onchange="toggleFilter()">
                    <option value="harian" {{ $periode == 'harian' ? 'selected' : '' }}>Harian</option>
                    <option value="bulanan" {{ $periode == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahunan" {{ $periode == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                </select>
            </div>
            
            <div class="col-md-3" id="filter-harian" style="display: {{ $periode == 'harian' ? 'block' : 'none' }}">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}">
            </div>
            
            <div class="col-md-3" id="filter-bulanan" style="display: {{ $periode == 'bulanan' ? 'block' : 'none' }}">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    @for($i=1; $i<=12; $i++)
                        @php $m = str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$i,1)) }}</option>
                    @endfor
                </select>
            </div>
            
            <div class="col-md-3" id="filter-tahunan" style="display: {{ in_array($periode, ['bulanan','tahunan']) ? 'block' : 'none' }}">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ $tahun }}" min="2020">
            </div>
            
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-search me-1"></i> Tampilkan</button>
            </div>
        </div>
    </form>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-summary bg-success">
            <h6 class="mb-2 opacity-75">Total Pemasukan Denda</h6>
            <h3 class="fw-bold mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-summary bg-primary">
            <h6 class="mb-2 opacity-75">Total Transaksi</h6>
            <h3 class="fw-bold mb-0">{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-summary bg-danger">
            <h6 class="mb-2 opacity-75">Total Denda Belum Lunas</h6>
            <h3 class="fw-bold mb-0">Rp {{ number_format($totalDendaBelumLunas, 0, ',', '.') }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-summary" style="background:#fd7e14;">
            <h6 class="mb-2 opacity-75">Jumlah Siswa Berdenda</h6>
            <h3 class="fw-bold mb-0">{{ number_format($jumlahSiswaBerdenda, 0, ',', '.') }} Siswa</h3>
        </div>
    </div>
</div>

@if(!empty($chartData) && ($periode == 'bulanan' || $periode == 'tahunan'))
<div class="card-table mb-4">
    <h5 class="fw-bold mb-3">Grafik Pemasukan</h5>
    <canvas id="pemasukanChart" height="80"></canvas>
</div>
@endif

<div class="card-table">
    <h5 class="fw-bold mb-3">Rincian Transaksi Pembayaran</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Buku</th>
                    <th>Total Denda</th>
                    <th>Dibayar</th>
                    <th>Sisa</th>
                    <th>Status</th>
                    <th>Jenis</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $k => $item)
                <tr>
                    <td>{{ $k+1 }}</td>
                    <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $item->peminjaman->siswa->nama ?? '-' }}</td>
                    <td>{{ $item->peminjaman->buku->judul ?? '-' }}</td>
                    <td>Rp {{ number_format($item->peminjaman->denda, 0, ',', '.') }}</td>
                    <td class="text-success fw-bold">Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                    <td class="text-danger fw-bold">Rp {{ number_format($item->sisa_denda, 0, ',', '.') }}</td>
                    <td>
                        @if($item->peminjaman->status_denda == 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($item->peminjaman->status_denda == 'cicilan')
                            <span class="badge bg-warning text-dark">Cicilan</span>
                        @else
                            <span class="badge bg-danger">Belum Bayar</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $item->jenis == 'lunas' ? 'bg-primary' : 'bg-secondary' }}">
                            {{ ucfirst($item->jenis) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">Tidak ada data transaksi pembayaran pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function toggleFilter() {
        const periode = document.getElementById('periode').value;
        document.getElementById('filter-harian').style.display = periode === 'harian' ? 'block' : 'none';
        document.getElementById('filter-bulanan').style.display = periode === 'bulanan' ? 'block' : 'none';
        document.getElementById('filter-tahunan').style.display = (periode === 'bulanan' || periode === 'tahunan') ? 'block' : 'none';
    }

    @if(!empty($chartData) && ($periode == 'bulanan' || $periode == 'tahunan'))
    const ctx = document.getElementById('pemasukanChart').getContext('2d');
    const labels = {!! json_encode(array_keys($chartData)) !!};
    const dataVals = {!! json_encode(array_values($chartData)) !!};
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nominal Pemasukan (Rp)',
                data: dataVals,
                backgroundColor: '#198754',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
    @endif
</script>

@endsection
