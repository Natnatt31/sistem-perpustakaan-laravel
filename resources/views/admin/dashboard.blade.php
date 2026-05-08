@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')

<style>
    .stat-card {
        background: #fff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: var(--card-shadow);
        border: none;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 24px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 22px 45px rgba(112, 144, 176, 0.2);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        flex-shrink: 0;
    }

    .icon-blue { background: #E9EDF7; color: #4318FF; }
    .icon-green { background: #E2F6ED; color: #05CD99; }
    .icon-orange { background: #FFF4E5; color: #FFB547; }
    .icon-purple { background: #F4E8FF; color: #8F5BFF; }
    .icon-red { background: #FEECEE; color: #EE5D50; }
    .icon-teal { background: #E0F9F8; color: #00B5B8; }
    .icon-amber { background: #FFF3CD; color: #856404; }
    .icon-pink { background: #F8D7DA; color: #721C24; }
    .icon-dark { background: #E9ECEF; color: #495057; }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-title {
        color: var(--text-muted);
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .stat-value {
        color: var(--text-main);
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        line-height: 1.2;
    }

    .dashboard-header-text {
        font-size: 16px;
        color: var(--text-muted);
        margin-bottom: 30px;
    }

    /* Sections Shared Style */
    .section-wrapper { margin-bottom: 32px; }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-main);
        margin: 0;
        display: flex;
        align-items: center;
    }
    .section-title i { margin-right: 10px; color: var(--brand-color); }
    .section-link {
        font-size: 14px;
        font-weight: 600;
        color: var(--brand-color);
        text-decoration: none;
        transition: opacity 0.2s;
    }
    .section-link:hover { opacity: 0.8; }

    /* Book Cards */
    .book-card {
        background: #fff;
        border-radius: 16px;
        padding: 16px;
        box-shadow: var(--card-shadow);
        height: 100%;
        position: relative;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
        margin-bottom: 20px;
    }
    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 20px 40px rgba(112, 144, 176, 0.15);
    }
    .book-cover {
        width: 100%;
        height: 180px;
        border-radius: 12px;
        object-fit: cover;
        margin-bottom: 12px;
        background: #F4F7FE;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #A3AED0;
        font-size: 40px;
    }
    .book-rank {
        position: absolute;
        top: 24px;
        left: 24px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: white;
        font-size: 13px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .rank-1 { background: #F6A700; } /* Gold */
    .rank-2 { background: #A3AED0; } /* Silver */
    .rank-3 { background: #CD7F32; } /* Bronze */
    .rank-other { background: #2B3674; }
    
    .book-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .book-meta {
        font-size: 12px;
        margin-bottom: 8px;
    }
    .book-meta .badge { font-weight: 500; font-size: 10px; margin-right: 4px; border-radius: 4px; }
    .book-count {
        margin-top: auto;
        font-size: 13px;
        font-weight: 600;
        color: var(--brand-color);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Quick Action Cards */
    .action-btn-card {
        background: #fff;
        border-radius: 16px;
        padding: 16px 20px;
        box-shadow: var(--card-shadow);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.2s, box-shadow 0.2s;
        height: 100%;
        margin-bottom: 20px;
    }
    .action-btn-card:hover {
        transform: scale(1.02);
        box-shadow: 0px 15px 30px rgba(112, 144, 176, 0.15);
    }
    .action-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }
    .action-text {
        display: flex;
        flex-direction: column;
    }
    .action-text strong {
        color: var(--text-main);
        font-size: 15px;
        font-weight: 700;
    }
    .action-text small {
        color: var(--text-muted);
        font-size: 12px;
        margin-top: 2px;
    }
</style>

<!-- 1. GREETING -->
<p class="dashboard-header-text">Selamat datang kembali! Berikut ringkasan aktivitas perpustakaan hari ini ({{ date('d M Y') }}).</p>

<!-- 2. STAT CARDS UTAMA -->
<div class="row section-wrapper">
    <!-- Siswa Card -->
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info">
                <span class="stat-title">Total Siswa</span>
                <h3 class="stat-value">{{ $totalSiswa }}</h3>
            </div>
        </div>
    </div>
    <!-- Buku Card -->
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-journals"></i>
            </div>
            <div class="stat-info">
                <span class="stat-title">Total Buku</span>
                <h3 class="stat-value">{{ $totalBuku }}</h3>
            </div>
        </div>
    </div>
    <!-- Stok Buku Card -->
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="bi bi-stack"></i>
            </div>
            <div class="stat-info">
                <span class="stat-title">Stok Buku</span>
                <h3 class="stat-value">{{ $stokBuku }}</h3>
            </div>
        </div>
    </div>
    <!-- Buku Dipinjam Card -->
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon icon-orange">
                <i class="bi bi-book-half"></i>
            </div>
            <div class="stat-info">
                <span class="stat-title">Buku Dipinjam</span>
                <h3 class="stat-value">{{ $bukuDipinjam }}</h3>
            </div>
        </div>
    </div>
    <!-- Buku Tersedia Card -->
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon icon-teal">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="stat-info">
                <span class="stat-title">Buku Tersedia</span>
                <h3 class="stat-value">{{ $bukuTersedia }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- 3. RINGKASAN DENDA -->
<div class="section-wrapper">
    <div class="section-header">
        <h2 class="section-title"><i class="bi bi-wallet2"></i> Ringkasan Denda</h2>
        <a href="{{ route('laporan.index') }}" class="section-link">Lihat Laporan Lengkap →</a>
    </div>
    <div class="row">
        <!-- Pemasukan Hari Ini -->
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Denda terkumpul hari ini</span>
                    <h3 class="stat-value text-success" style="font-size: 20px;">Rp {{ number_format($dendaHariIni, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <!-- Pemasukan Bulan Ini -->
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <i class="bi bi-calendar-month"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Denda terkumpul bulan ini</span>
                    <h3 class="stat-value text-primary" style="font-size: 20px;">Rp {{ number_format($dendaBulanIni, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <!-- Belum Lunas -->
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-red">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total denda belum terbayar</span>
                    <h3 class="stat-value text-danger" style="font-size: 20px;">Rp {{ number_format($dendaBelumLunas, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <!-- Siswa Berdenda -->
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-orange">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Masih memiliki tunggakan</span>
                    <h3 class="stat-value" style="font-size: 20px;">{{ $siswaBerdenda }} <small style="font-size:14px;font-weight:500;">siswa</small></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. BUKU PALING SERING DIPINJAM -->
<div class="section-wrapper">
    <div class="section-header">
        <h2 class="section-title"><i class="bi bi-fire text-danger"></i> Buku Paling Sering Dipinjam</h2>
        <a href="/perpustakaan/buku" class="section-link">Lihat Semua Buku →</a>
    </div>
    <div class="row">
        @foreach($bukuTerpopuler as $index => $buku)
        <div class="col-lg-2 col-md-4 col-sm-6">
            <div class="book-card">
                @php $rankClass = 'rank-other'; @endphp
                @if($index == 0) @php $rankClass = 'rank-1'; @endphp @endif
                @if($index == 1) @php $rankClass = 'rank-2'; @endphp @endif
                @if($index == 2) @php $rankClass = 'rank-3'; @endphp @endif
                
                <div class="book-rank {{ $rankClass }}">{{ $index + 1 }}</div>
                
                @if($buku->cover)
                    <img src="{{ asset('storage/covers/'.$buku->cover) }}" class="book-cover" alt="Cover">
                @else
                    <div class="book-cover">
                        <i class="bi bi-book"></i>
                    </div>
                @endif
                
                <div class="book-title">{{ $buku->judul }}</div>
                <div class="book-meta">
                    <span class="badge bg-primary">{{ $buku->kategori->nama ?? '-' }}</span>
                    <span class="badge bg-secondary">{{ $buku->rak ?? '-' }}</span>
                </div>
                <div class="book-count">
                    <i class="bi bi-arrow-repeat"></i> {{ $buku->peminjamans_count }} kali dipinjam
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @if($bukuTerpopuler->isEmpty())
        <div class="text-muted"><i class="bi bi-info-circle me-1"></i>Belum ada data peminjaman buku.</div>
    @endif
</div>

<!-- 5. AKSI CEPAT -->
<div class="section-wrapper">
    <div class="section-header mb-3">
        <h2 class="section-title"><i class="bi bi-lightning-charge-fill text-warning"></i> Aksi Cepat</h2>
    </div>
    <div class="row">
        <!-- GROUP 1: TAMBAH DATA -->
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/siswa/add" class="action-btn-card">
                <div class="action-icon icon-blue"><i class="bi bi-person-plus-fill"></i></div>
                <div class="action-text">
                    <strong>+ Tambah Siswa</strong>
                    <small>Input siswa anggota perpus</small>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/buku/add" class="action-btn-card">
                <div class="action-icon icon-green"><i class="bi bi-journal-plus"></i></div>
                <div class="action-text">
                    <strong>+ Tambah Buku</strong>
                    <small>Daftarkan literasi stok baru</small>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/peminjaman/add" class="action-btn-card">
                <div class="action-icon icon-orange"><i class="bi bi-cart-plus-fill"></i></div>
                <div class="action-text">
                    <strong>+ Tambah Peminjaman</strong>
                    <small>Buat transaksi peminjaman</small>
                </div>
            </a>
        </div>

        <!-- GROUP 2: KELOLA DATA -->
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/siswa" class="action-btn-card">
                <div class="action-icon icon-purple"><i class="bi bi-people-fill"></i></div>
                <div class="action-text">
                    <strong>Kelola Siswa</strong>
                    <small>{{ $totalSiswa }} siswa terdaftar</small>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/buku" class="action-btn-card">
                <div class="action-icon icon-teal"><i class="bi bi-journals"></i></div>
                <div class="action-text">
                    <strong>Kelola Buku</strong>
                    <small>{{ $totalBuku }} buku tersedia</small>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/peminjaman" class="action-btn-card">
                <div class="action-icon icon-pink"><i class="bi bi-card-checklist"></i></div>
                <div class="action-text">
                    <strong>Kelola Peminjaman</strong>
                    <small>{{ $totalDipinjam }} sedang dipinjam</small>
                </div>
            </a>
        </div>

        <!-- GROUP 3: LAPORAN & PENGATURAN -->
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('laporan.index') }}" class="action-btn-card">
                <div class="action-icon icon-red"><i class="bi bi-file-earmark-bar-graph"></i></div>
                <div class="action-text">
                    <strong>Laporan Denda</strong>
                    <small>Harian, bulanan, tahunan</small>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/kategori" class="action-btn-card">
                <div class="action-icon icon-amber"><i class="bi bi-tags-fill"></i></div>
                <div class="action-text">
                    <strong>Kelola Kategori</strong>
                    <small>Atur rak per kategori</small>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="/perpustakaan/users" class="action-btn-card">
                <div class="action-icon icon-dark"><i class="bi bi-shield-lock-fill"></i></div>
                <div class="action-text">
                    <strong>Kelola Users</strong>
                    <small>Manajemen akun admin</small>
                </div>
            </a>
        </div>
    </div>
</div>

@endsection
