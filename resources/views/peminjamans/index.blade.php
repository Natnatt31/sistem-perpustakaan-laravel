@extends('layouts.admin')

@section('title', 'Data Peminjaman')

@section('content')

<style>
    /* ── Card info stats ─────────────────────────── */
    .info-card {
        background: #fff;
        border-radius: 20px;
        padding: 22px 26px;
        box-shadow: 0px 18px 40px rgba(112, 144, 176, 0.12);
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 24px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 24px 48px rgba(112, 144, 176, 0.22);
    }
    .info-card .ic-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }
    .ic-orange { background: #FFF4E5; color: #FFB547; }
    .ic-red    { background: #FEECEE; color: #EE5D50; }
    .info-card .ic-body { display: flex; flex-direction: column; }
    .info-card .ic-label {
        font-size: 12px;
        font-weight: 600;
        color: #A3AED0;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 2px;
    }
    .info-card .ic-value {
        font-size: 26px;
        font-weight: 700;
        color: #2B3674;
        line-height: 1.2;
    }

    /* ── Table card ──────────────────────────────── */
    .table-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0px 18px 40px rgba(112, 144, 176, 0.12);
        padding: 24px;
        margin-bottom: 24px;
    }
    .page-action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .page-action-bar h4 {
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }
    .action-buttons { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }

    /* ── Buttons ─────────────────────────────────── */
    .btn-add {
        background: #4318FF;
        color: #fff;
        border: none;
        padding: 10px 22px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
        text-decoration: none;
    }
    .btn-add:hover { background: #3311cc; color: #fff; }

    .btn-filter {
        background: #E0F9F8;
        color: #00B5B8;
        border: none;
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
        text-decoration: none;
        cursor: pointer;
    }
    .btn-filter:hover  { background: #c4f2f1; color: #00B5B8; }
    .btn-filter.active { background: #00B5B8; color: #fff; }
    .btn-filter.active:hover { background: #009a9d; color: #fff; }

    .btn-denda {
        background: #FFF4E5;
        color: #FFB547;
        border: none;
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
        cursor: pointer;
    }
    .btn-denda:hover { background: #ffe5b5; color: #e09000; }

    /* ── Table ───────────────────────────────────── */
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
    .badge-status {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-dipinjam { background: #FFF4E5; color: #FFB547; }
    .badge-kembali  { background: #E2F6ED; color: #05CD99; }
    .badge-telat    { background: #FFE5E5; color: #E31A1A; }

    .denda-badge    { font-weight: 700; font-size: 13px; }
    .denda-ada      { color: #E31A1A; }
    .denda-nihil    { color: #A3AED0; }

    .btn-edit-sm {
        background: #EEF2FF;
        color: #4318FF;
        border: none;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        margin-right: 4px;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-edit-sm:hover { background: #dde4ff; color: #4318FF; }
    .btn-hapus-sm {
        background: #FFE5E5;
        color: #E31A1A;
        border: none;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-hapus-sm:hover { background: #fccfcf; }

    /* ── Modal denda – slight override ──────────── */
    .modal-content { border-radius: 20px; border: none; }
    .modal-header  { border-bottom: 1px solid #F4F7FE; padding: 20px 24px 16px; }
    .modal-body    { padding: 24px; }
    .modal-footer  { border-top: 1px solid #F4F7FE; padding: 16px 24px 20px; }
</style>




{{-- ── Card Info Stats ─────────────────────────────────────────────── --}}
<div class="row mb-2">
    <div class="col-md-6">
        <div class="info-card">
            <div class="ic-icon ic-orange">
                <i class="bi bi-book-half"></i>
            </div>
            <div class="ic-body">
                <span class="ic-label">Total Buku Dipinjam</span>
                <span class="ic-value">{{ $totalDipinjam }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="info-card">
            <div class="ic-icon ic-red">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="ic-body">
                <span class="ic-label">Total Denda Terkumpul</span>
                <span class="ic-value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ── Table Card ──────────────────────────────────────────────────── --}}
<div class="table-card">
    <div class="page-action-bar">
        <h4>📋 Data Peminjaman</h4>
        <div class="action-buttons">
            {{-- Filter Berdenda --}}
            @if($filter === 'berdenda')
                <a href="/perpustakaan/peminjaman" class="btn-filter active">
                    <i class="bi bi-funnel-fill me-1"></i> Berdenda (aktif)
                </a>
            @else
                <a href="/perpustakaan/peminjaman?filter=berdenda" class="btn-filter">
                    <i class="bi bi-funnel me-1"></i> Tampilkan yang Berdenda
                </a>
            @endif

            {{-- Atur Denda/Hari --}}
            <button class="btn-denda" data-bs-toggle="modal" data-bs-target="#modalDenda">
                <i class="bi bi-gear-fill me-1"></i> Atur Denda/Hari
            </button>

            <a href="/perpustakaan/peminjaman/add" class="btn-add">
                + Tambah Peminjaman
            </a>
        </div>
    </div>

    {{-- Info denda per hari aktif --}}
    <div class="mb-3" style="font-size:13px; color:#A3AED0;">
        <i class="bi bi-info-circle me-1"></i>
        Denda keterlambatan saat ini: <strong style="color:#FFB547;">Rp {{ number_format($dendaPerHari, 0, ',', '.') }} / hari</strong>
        @if($filter === 'berdenda')
            &nbsp;·&nbsp;
            <span style="color:#00B5B8; font-weight:600;">
                <i class="bi bi-funnel-fill"></i> Menampilkan hanya data berdenda
            </span>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Durasi</th>
                    <th>Tenggat Kembali</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $key => $p)
                @php
                    $today        = \Carbon\Carbon::today();
                    $tenggat      = $p->tenggat_kembali ? \Carbon\Carbon::parse($p->tenggat_kembali) : null;
                    $isTelat      = $p->status == 'dipinjam' && $tenggat && $today->greaterThan($tenggat);
                    $dendaHariIni = 0;
                    if ($isTelat) {
                        $dendaHariIni = $today->diffInDays($tenggat) * \App\Models\Peminjaman::DENDA_PER_HARI;
                    }
                @endphp
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td><strong>{{ $p->siswa->nama ?? '-' }}</strong></td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->durasi_pinjam ?? '-' }} hari</td>
                    <td>
                        @if($tenggat)
                            @if($isTelat)
                                <span style="color:#E31A1A; font-weight:600;">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    {{ $tenggat->format('d M Y') }}
                                </span>
                            @else
                                {{ $tenggat->format('d M Y') }}
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                    <td>
                        @if($p->status == 'dipinjam')
                            @if($isTelat)
                                <span class="badge-status badge-telat">🔴 Telat</span>
                            @else
                                <span class="badge-status badge-dipinjam">🟡 Dipinjam</span>
                            @endif
                        @else
                            <span class="badge-status badge-kembali">✅ Dikembalikan</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status == 'dikembalikan')
                            @if($p->denda > 0)
                                <div class="mb-1">
                                    <span class="denda-badge denda-ada" style="font-size:14px;">Total: Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                                </div>
                                @if($p->sisa_denda > 0)
                                    <div class="text-danger" style="font-size:12px; font-weight:600;">Sisa: Rp {{ number_format($p->sisa_denda, 0, ',', '.') }}</div>
                                @endif
                                <div class="mt-1">
                                    @if($p->status_denda == 'belum_bayar')
                                        <span class="badge bg-danger rounded-pill">Belum Bayar</span>
                                    @elseif($p->status_denda == 'cicilan')
                                        <span class="badge bg-warning text-dark rounded-pill">Cicilan</span>
                                    @else
                                        <span class="badge bg-success rounded-pill">Lunas</span>
                                    @endif
                                </div>
                            @else
                                <span class="denda-badge denda-nihil">Nihil</span>
                            @endif
                        @elseif($isTelat)
                            <span class="denda-badge denda-ada">~Rp {{ number_format($dendaHariIni, 0, ',', '.') }}</span>
                        @else
                            <span class="denda-badge denda-nihil">-</span>
                        @endif
                    </td>
                    <td>
                        {{-- Tombol Riwayat Pembayaran --}}
                        @if($p->denda > 0)
                            <a href="/perpustakaan/pembayaran-denda/{{ $p->id }}/riwayat" class="btn btn-sm btn-light text-primary fw-bold px-2 py-1 mb-1 me-1" style="border-radius:6px; font-size:11px;">Riwayat Bayar</a>
                        @endif

                        {{-- Tombol Bayar --}}
                        @if($p->denda > 0 && $p->status_denda != 'lunas')
                            <button class="btn btn-success btn-sm" 
                                onclick="bukaPembayaran(
                                    {{ $p->id }},
                                    '{{ addslashes($p->siswa->nama ?? '-') }}',
                                    '{{ addslashes($p->buku->judul ?? '-') }}',
                                    {{ $p->denda }},
                                    {{ $p->denda_terbayar ?? 0 }},
                                    {{ $p->sisa_denda > 0 ? $p->sisa_denda : ($p->denda - $p->denda_terbayar) }}
                                )">
                                <i class="bi bi-cash-coin"></i> Bayar
                            </button>
                        @endif
                        
                        {{-- Tombol Edit --}}
                        <button type="button" class="btn-edit-sm"
                            onclick="konfirmasiEdit(
                                '/perpustakaan/peminjaman/edit/{{ $p->id }}',
                                '{{ addslashes($p->siswa->nama ?? "-") }} — {{ addslashes($p->buku->judul ?? "-") }}'
                            )">
                            Edit
                        </button>

                        {{-- Tombol Hapus --}}
                        <button type="button" class="btn-hapus-sm"
                            onclick="konfirmasiHapus(
                                'form-hapus-p-{{ $p->id }}',
                                '{{ addslashes($p->siswa->nama ?? "-") }} — {{ addslashes($p->buku->judul ?? "-") }}'
                            )">
                            Hapus
                        </button>

                        {{-- Hidden form untuk DELETE --}}
                        <form id="form-hapus-p-{{ $p->id }}"
                              action="/perpustakaan/peminjaman/{{ $p->id }}"
                              method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                        Tidak ada data peminjaman{{ $filter === 'berdenda' ? ' yang berdenda' : '' }}.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── Modal Atur Denda Per Hari ────────────────────────────────────── --}}
<div class="modal fade" id="modalDenda" tabindex="-1" aria-labelledby="modalDendaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalDendaLabel">
                    <i class="bi bi-gear-fill text-warning me-2"></i>Atur Denda / Hari
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peminjaman.updateDendaPerHari') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted mb-3" style="font-size:13px;">
                        Nilai ini digunakan untuk menghitung denda keterlambatan pengembalian buku. 
                        Perubahan akan berlaku untuk peminjaman baru.
                    </p>
                    <label class="form-label fw-semibold">Nominal Denda per Hari (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input
                            type="number"
                            name="denda_per_hari"
                            class="form-control"
                            value="{{ $dendaPerHari }}"
                            min="0"
                            step="500"
                            required
                            placeholder="cth: 5000"
                        >
                        <span class="input-group-text">/ hari</span>
                    </div>
                    <div class="form-text mt-1">Nilai saat ini: <strong>Rp {{ number_format($dendaPerHari, 0, ',', '.') }}</strong>/hari</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold text-white">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── Modal Konfirmasi Hapus ───────────────────────────────────────── --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content text-center">
            <div class="modal-body py-4 px-4">
                <div style="font-size:48px; margin-bottom:12px;">🗑️</div>
                <h5 class="fw-bold mb-2" style="color:#2B3674;">Hapus Data?</h5>
                <p class="text-muted mb-1" id="hapus-nama-label" style="font-size:14px;"></p>
                <p class="mb-4" style="font-size:13px; color:#A3AED0;">
                    Apakah Anda yakin ingin menghapus data ini?<br>
                    <strong style="color:#E31A1A;">Tindakan ini tidak dapat dibatalkan.</strong>
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light fw-semibold px-4"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger fw-bold px-4"
                        id="btn-konfirmasi-hapus">
                        <i class="bi bi-trash me-1"></i> Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Modal Konfirmasi Edit ────────────────────────────────────────── --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content text-center">
            <div class="modal-body py-4 px-4">
                <div style="font-size:48px; margin-bottom:12px;">✏️</div>
                <h5 class="fw-bold mb-2" style="color:#2B3674;">Edit Data?</h5>
                <p class="text-muted mb-1" id="edit-nama-label" style="font-size:14px;"></p>
                <p class="mb-4" style="font-size:13px; color:#A3AED0;">
                    Apakah Anda yakin ingin mengedit data ini?
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light fw-semibold px-4"
                        data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="btn-konfirmasi-edit"
                        class="btn btn-primary fw-bold px-4">
                        <i class="bi bi-pencil me-1"></i> Ya, Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function konfirmasiHapus(formId, namaData) {
        document.getElementById('hapus-nama-label').textContent = namaData;
        const btnHapus = document.getElementById('btn-konfirmasi-hapus');
        btnHapus.onclick = function () {
            document.getElementById(formId).submit();
        };
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }

    function konfirmasiEdit(url, namaData) {
        document.getElementById('edit-nama-label').textContent = namaData;
        document.getElementById('btn-konfirmasi-edit').href = url;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
</script>

{{-- ── Modal Pembayaran ────────────────────────────────────────── --}}
<div class="modal fade" id="modalPembayaran" tabindex="-1">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content text-start">
      
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="fw-bold mb-0">
          <i class="bi bi-cash-coin text-success"></i> Pembayaran Denda
        </h5>
        <button type="button" class="btn-close" 
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body py-4">
        <!-- Info Peminjaman -->
        <div class="alert alert-light border mb-3" style="border-radius:12px;">
          <div class="row">
            <div class="col-6">
              <small class="text-muted">Nama Siswa</small>
              <p class="fw-bold mb-1 text-dark" id="info-siswa"></p>
              <small class="text-muted">Buku</small>
              <p class="fw-bold mb-0 text-dark" id="info-buku"></p>
            </div>
            <div class="col-6 text-end">
              <small class="text-muted">Total Denda</small>
              <p class="fw-bold text-danger mb-1" id="info-total-denda"></p>
              <small class="text-muted">Sudah Dibayar</small>
              <p class="fw-bold text-success mb-1" id="info-terbayar"></p>
              <small class="text-muted">Sisa Denda</small>
              <p class="fw-bold text-danger mb-0" id="info-sisa" style="font-size:16px;"></p>
            </div>
          </div>
        </div>

        <!-- Progress bar cicilan -->
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-1">
             <small class="text-muted fw-bold">Progress Pembayaran</small>
             <small id="progress-label" class="text-success fw-bold"></small>
          </div>
          <div class="progress" style="height:10px; border-radius:10px; background:#e9ecef;">
            <div class="progress-bar bg-success" 
                 id="progress-bayar" style="width:0%"></div>
          </div>
        </div>

        <!-- Form Pembayaran -->
        <form id="formPembayaran" method="POST">
          @csrf
          
          <div class="mb-3 text-start">
            <label class="form-label fw-bold">Jumlah Bayar</label>
            <div class="input-group">
              <span class="input-group-text bg-white">Rp</span>
              <input type="number" name="jumlah_bayar" 
                     id="input-jumlah-bayar"
                     class="form-control" 
                     placeholder="Masukkan jumlah"
                     min="1" required>
            </div>
            <small class="text-muted">
              Maksimal: <span id="label-maks" class="fw-bold"></span>
            </small>
          </div>

          <div class="mb-3 text-start">
            <label class="form-label fw-bold">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
            <input type="text" name="keterangan" 
                   class="form-control"
                   placeholder="Contoh: Pembayaran cicilan ke-1">
          </div>

          <!-- Tombol bayar lunas otomatis -->
          <div class="d-grid gap-2 mt-2">
            <button type="button" class="btn btn-light text-success fw-bold border-success"
                    id="btn-lunas-otomatis"
                    onclick="bayarLunas()">
              <i class="bi bi-check-circle-fill me-1"></i> 
              Bayar Lunas Sekarang
            </button>
          </div>

        </form>
      </div>

      <div class="modal-footer border-top-0 pt-0">
        <button type="button" class="btn btn-light px-4 fw-semibold" 
                data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success px-4 fw-bold"
                onclick="submitPembayaran()">
          <i class="bi bi-wallet2 me-1"></i> Bayar
        </button>
      </div>

    </div>
  </div>
</div>

<script>
console.log('Script Pembayaran loaded.');
let sisaDendaGlobal = 0;
let peminjamanIdGlobal = 0;

function bukaPembayaran(id, siswa, buku, totalDenda, terbayar, sisa) {
    console.log('Membuka Pembayaran untuk Peminjaman ID:', id);
    peminjamanIdGlobal = id;
    sisaDendaGlobal = sisa;

    // Isi info
    document.getElementById('info-siswa').textContent = siswa;
    document.getElementById('info-buku').textContent = buku;
    document.getElementById('info-total-denda').textContent = 
        'Rp ' + totalDenda.toLocaleString('id-ID');
    document.getElementById('info-terbayar').textContent = 
        'Rp ' + terbayar.toLocaleString('id-ID');
    document.getElementById('info-sisa').textContent = 
        'Rp ' + sisa.toLocaleString('id-ID');
    document.getElementById('label-maks').textContent = 
        'Rp ' + sisa.toLocaleString('id-ID');

    // Progress bar
    let persen = totalDenda > 0 ? (terbayar / totalDenda * 100) : 0;
    document.getElementById('progress-bayar').style.width = persen + '%';
    document.getElementById('progress-label').textContent = 
        Math.round(persen) + '% sudah dibayar';

    // Set max input
    document.getElementById('input-jumlah-bayar').max = sisa;
    document.getElementById('input-jumlah-bayar').value = '';

    // Set action form
    document.getElementById('formPembayaran').action = 
        '/perpustakaan/pembayaran-denda/' + id;

    // Buka modal
    new bootstrap.Modal(
        document.getElementById('modalPembayaran')
    ).show();
}

function bayarLunas() {
    document.getElementById('input-jumlah-bayar').value = 
        sisaDendaGlobal;
}

function submitPembayaran() {
    const jumlah = parseInt(
        document.getElementById('input-jumlah-bayar').value
    );

    if (!jumlah || jumlah <= 0) {
        alert('Masukkan jumlah pembayaran yang valid!');
        return;
    }

    if (jumlah > sisaDendaGlobal) {
        alert('Jumlah bayar melebihi sisa denda!');
        return;
    }

    document.getElementById('formPembayaran').submit();
}
</script>

@endsection
