<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Admin Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-bg: #F4F7FE;
            --sidebar-bg: #FFFFFF;
            --text-main: #2B3674;
            --text-muted: #A3AED0;
            --brand-color: #4318FF;
            --brand-hover: #F4F7FE;
            --card-shadow: 0px 18px 40px rgba(112, 144, 176, 0.12);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Sidebar Wrapper */
        .sidebar-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background-color: var(--sidebar-bg);
            border-right: none;
            box-shadow: 14px 17px 40px 4px rgba(112, 144, 176, 0.08);
            z-index: 1000;
            padding: 30px 20px;
            overflow-y: auto;
        }

        .sidebar-brand {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .sidebar-brand i {
            color: var(--brand-color);
            font-size: 28px;
        }

        .nav-link {
            color: var(--text-muted);
            font-weight: 500;
            padding: 14px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all 0.3s ease;
            margin-bottom: 8px;
        }

        .nav-link i {
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background-color: var(--brand-hover);
            color: var(--brand-color);
        }

        .nav-link:hover i, .nav-link.active i {
            color: var(--brand-color);
        }

        /* Main Content Wrapper */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            padding: 20px 30px;
            transition: all 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            background: transparent;
            padding: 10px 0 30px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-navbar .page-title {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            color: var(--text-main);
        }

        .top-navbar .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fff;
            padding: 8px 20px;
            border-radius: 30px;
            box-shadow: var(--card-shadow);
        }
        
        .user-profile span {
            font-weight: 600;
            font-size: 14px;
        }

        /* Custom Buttons */
        .btn-custom-logout {
            background: transparent;
            border: none;
            color: #E31A1A;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.2s;
        }
        .btn-custom-logout:hover {
            opacity: 0.7;
        }

        @media (max-width: 991px) {
            .sidebar-wrapper {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
        }

        /* ── Toast Notifikasi ───────────────────────────────── */
        .toast-container-custom {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .toast-custom {
            min-width: 300px;
            max-width: 380px;
            border-radius: 16px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.14);
            animation: toastSlideIn 0.35s cubic-bezier(0.34,1.56,0.64,1) both;
            opacity: 1;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .toast-custom.hiding {
            opacity: 0;
            transform: translateX(30px);
        }
        @keyframes toastSlideIn {
            from { opacity: 0; transform: translateX(40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .toast-custom.toast-success { background: #fff; border-left: 5px solid #05CD99; }
        .toast-custom.toast-error   { background: #fff; border-left: 5px solid #EE5D50; }
        .toast-custom.toast-info    { background: #fff; border-left: 5px solid #4318FF; }
        .toast-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .toast-success .toast-icon { background: #E2F6ED; color: #05CD99; }
        .toast-error   .toast-icon { background: #FEECEE; color: #EE5D50; }
        .toast-info    .toast-icon { background: #EEF2FF; color: #4318FF; }
        .toast-body-text { flex: 1; }
        .toast-body-text .toast-title {
            font-weight: 700;
            font-size: 14px;
            color: #2B3674;
            margin-bottom: 2px;
        }
        .toast-body-text .toast-msg {
            font-size: 13px;
            color: #A3AED0;
            margin: 0;
        }
        .toast-close {
            background: none;
            border: none;
            color: #A3AED0;
            font-size: 18px;
            cursor: pointer;
            padding: 0;
            line-height: 1;
            flex-shrink: 0;
            transition: color 0.2s;
        }
        .toast-close:hover { color: #2B3674; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar-wrapper">
    <div class="sidebar-brand">
        <img src="{{ asset('images/logo.png') }}" alt="LibAdmin Logo" style="height: 40px; width: auto; object-fit: contain;">
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->is('perpustakaan/dashboard') ? 'active' : '' }}" href="/perpustakaan/dashboard">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('perpustakaan/siswa*') ? 'active' : '' }}" href="/perpustakaan/siswa">
                <i class="bi bi-people-fill"></i> Siswa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('perpustakaan/buku*') ? 'active' : '' }}" href="/perpustakaan/buku">
                <i class="bi bi-journal-bookmark-fill"></i> Buku
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('perpustakaan/kategori*') ? 'active' : '' }}" href="/perpustakaan/kategori">
                <i class="bi bi-tags-fill"></i> Kategori
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('perpustakaan/peminjaman*') ? 'active' : '' }}" href="/perpustakaan/peminjaman">
                <i class="bi bi-arrow-left-right"></i> Peminjaman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('perpustakaan/laporan*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Denda
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('perpustakaan/users*') ? 'active' : '' }}" href="/perpustakaan/users">
                <i class="bi bi-person-badge-fill"></i> Users
            </a>
        </li>
    </ul>
</div>

<!-- CONTENT -->
<div class="main-content">
    
    <div class="top-navbar">
        <h1 class="page-title">@yield('title')</h1>
        
        <div class="user-profile">
            <span>👋 Halo, {{ auth()->user()->name ?? 'Admin' }}</span>
            <span class="text-muted">|</span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-custom-logout"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </div>

    @yield('content')

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ── Toast Container ─────────────────────────────────────────────── -->
<div class="toast-container-custom" id="toastContainer"></div>

<script>
    // Konfigurasi toast dari session flash Laravel
    const toastQueue = [];

    @if(session('success'))
        toastQueue.push({ type: 'success', title: 'Berhasil!', msg: '{{ session('success') }}' });
    @endif

    @if(session('error'))
        toastQueue.push({ type: 'error', title: 'Gagal!', msg: '{{ session('error') }}' });
    @endif

    @if(session('info'))
        toastQueue.push({ type: 'info', title: 'Info', msg: '{{ session('info') }}' });
    @endif

    const toastIcons = {
        success : 'bi-check-circle-fill',
        error   : 'bi-x-circle-fill',
        info    : 'bi-info-circle-fill',
    };
    const toastTitles = {
        success : 'Berhasil!',
        error   : 'Gagal!',
        info    : 'Informasi',
    };

    function showToast(type, msg, duration = 3500) {
        const container = document.getElementById('toastContainer');
        const el = document.createElement('div');
        el.className = `toast-custom toast-${type}`;
        el.innerHTML = `
            <div class="toast-icon"><i class="bi ${toastIcons[type]}"></i></div>
            <div class="toast-body-text">
                <div class="toast-title">${toastTitles[type]}</div>
                <p class="toast-msg">${msg}</p>
            </div>
            <button class="toast-close" onclick="dismissToast(this.closest('.toast-custom'))">&times;</button>
        `;
        container.appendChild(el);

        // Auto-dismiss
        const timer = setTimeout(() => dismissToast(el), duration);
        el._timer = timer;
    }

    function dismissToast(el) {
        if (!el) return;
        clearTimeout(el._timer);
        el.classList.add('hiding');
        setTimeout(() => el.remove(), 420);
    }

    // Tampilkan semua toast dalam antrean
    document.addEventListener('DOMContentLoaded', () => {
        toastQueue.forEach((t, i) => {
            setTimeout(() => showToast(t.type, t.msg), i * 150);
        });
    });
</script>
</body>
</html>
