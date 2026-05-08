@extends('layouts.admin')

@section('title', 'Data Kategori')

@section('content')

<style>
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
        margin-bottom: 20px;
    }
    .page-action-bar h4 {
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }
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
</style>




<div class="table-card">
    <div class="mb-4 p-3 bg-light rounded d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1"><i class="bi bi-info-circle"></i> Info Rak:</h6>
            <small class="text-muted">
                Rak Terpakai: <span class="fw-bold">{{ implode(', ', $rakTerpakai) ?: '-' }}</span> <br>
                Rak Tersedia: <span class="fw-bold text-success">{{ implode(', ', array_slice($rakTersedia, 0, 10)) }}...</span>
            </small>
        </div>
        <button type="button" class="btn btn-warning fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalSwapRak">
            <i class="bi bi-arrow-left-right"></i> Tukar Rak
        </button>
    </div>

    <div class="page-action-bar">
        <h4>🏷️ Data Kategori</h4>
        <a href="/perpustakaan/kategori/add" class="btn-add">+ Tambah Kategori</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th>Rak</th>
                    <th>Jml Buku</th>
                    <th>Aksi Rak</th>
                    <th>Aksi Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategoris as $key => $kategori)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td><strong>{{ $kategori->nama_kategori }}</strong></td>
                    <td style="color:#A3AED0;">{{ $kategori->keterangan }}</td>
                    <td>
                        @if($kategori->rak)
                            <span class="badge bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                  style="width: 32px; height: 32px; font-size:14px;" 
                                  title="{{ $kategori->bukus->pluck('judul')->join(', ') }}">
                                  {{ $kategori->rak }}
                            </span>
                        @else
                            <span class="badge bg-secondary">Belum diatur</span>
                        @endif
                    </td>
                    <td>{{ $kategori->bukus_count }}</td>
                    <td style="min-width: 130px;">
                        <button class="btn btn-sm btn-outline-info border-0 shadow-sm bg-light" onclick="toggleEditRak({{ $kategori->id }})" title="Atur Rak">
                            <i class="bi bi-pencil-square"></i> Atur
                        </button>
                        <div id="form-rak-{{ $kategori->id }}" style="display:none;" class="mt-2 text-start">
                            <form action="{{ route('kategori.updateRak', $kategori->id) }}" method="POST" class="d-flex align-items-center">
                                @csrf @method('PATCH')
                                <input type="text" name="rak" class="form-control form-control-sm me-1 text-center fw-bold" 
                                       style="width:45px; text-transform:uppercase;" maxlength="1" value="{{ $kategori->rak }}" required>
                                <button type="submit" class="btn btn-sm btn-success p-1 px-2"><i class="bi bi-check2"></i></button>
                                <button type="button" class="btn btn-sm btn-light p-1 px-2 ms-1 border" onclick="toggleEditRak({{ $kategori->id }})"><i class="bi bi-x"></i></button>
                            </form>
                        </div>
                    </td>
                    <td>
                        <a href="/perpustakaan/kategori/edit/{{ $kategori->id }}" class="btn-edit-sm">Edit</a>
                        <form action="/perpustakaan/kategori/{{ $kategori->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus-sm" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Swap Rak -->
<div class="modal fade" id="modalSwapRak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kategori.swapRak') }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius:20px;" onsubmit="return confirmSwap()">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-arrow-left-right text-warning"></i> Tukar Rak Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <p class="text-muted small mb-4">Pilih dua kategori untuk saling menukar posisi rak mereka. Buku di dalamnya otomatis akan ikut berpindah rak.</p>
                
                <div class="row align-items-center">
                    <div class="col-5">
                        <label class="form-label fw-bold small">Kategori 1</label>
                        <select name="kategori_1" id="swap_kat_1" class="form-select form-select-sm" required onchange="updateSwapInfo()">
                            <option value="">Pilih Kategori 1...</option>
                            @foreach($kategoris as $kat)
                                @if($kat->rak)
                                <option value="{{ $kat->id }}" data-nama="{{ $kat->nama_kategori }}" data-rak="{{ $kat->rak }}">{{ $kat->nama_kategori }}</option>
                                @endif
                            @endforeach
                        </select>
                        <div class="mt-2 text-center text-muted small" id="info_rak_1">Rak: -</div>
                    </div>
                    
                    <div class="col-2 text-center text-warning fs-4">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>

                    <div class="col-5">
                        <label class="form-label fw-bold small">Kategori 2</label>
                        <select name="kategori_2" id="swap_kat_2" class="form-select form-select-sm" required onchange="updateSwapInfo()">
                            <option value="">Pilih Kategori 2...</option>
                            @foreach($kategoris as $kat)
                                @if($kat->rak)
                                <option value="{{ $kat->id }}" data-nama="{{ $kat->nama_kategori }}" data-rak="{{ $kat->rak }}">{{ $kat->nama_kategori }}</option>
                                @endif
                            @endforeach
                        </select>
                        <div class="mt-2 text-center text-muted small" id="info_rak_2">Rak: -</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning fw-bold text-dark">Tukar Sekarang</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleEditRak(id) {
    const form = document.getElementById('form-rak-' + id);
    if(form.style.display === 'none') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}

function updateSwapInfo() {
    const sel1 = document.getElementById('swap_kat_1');
    const sel2 = document.getElementById('swap_kat_2');

    const opt1 = sel1.options[sel1.selectedIndex];
    const opt2 = sel2.options[sel2.selectedIndex];

    document.getElementById('info_rak_1').innerHTML = opt1.value ? `Rak: <strong class="text-primary">${opt1.dataset.rak}</strong>` : 'Rak: -';
    document.getElementById('info_rak_2').innerHTML = opt2.value ? `Rak: <strong class="text-primary">${opt2.dataset.rak}</strong>` : 'Rak: -';
}

function confirmSwap() {
    const sel1 = document.getElementById('swap_kat_1');
    const sel2 = document.getElementById('swap_kat_2');
    
    if(!sel1.value || !sel2.value) return false;
    if(sel1.value === sel2.value) {
        alert('Kategori 1 dan Kategori 2 tidak boleh sama!');
        return false;
    }

    const opt1 = sel1.options[sel1.selectedIndex];
    const opt2 = sel2.options[sel2.selectedIndex];
    
    return confirm(`Yakin ingin menukar Rak [${opt1.dataset.rak}] milik [${opt1.dataset.nama}] dengan Rak [${opt2.dataset.rak}] milik [${opt2.dataset.nama}]?`);
}
</script>

@endsection
