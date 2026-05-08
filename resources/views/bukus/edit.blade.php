@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')
<h3>Edit Buku</h3>

<form action="/perpustakaan/buku/{{ $buku->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}" required>
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}" required>
    </div>
    <div class="mb-3">
        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" class="form-control" value="{{ $buku->tahun_terbit }}" required>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-control" required id="kategori_select" onchange="updateRak()">
            <option value="" data-nama="">-- Pilih Kategori --</option>
            @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}" data-nama="{{ htmlspecialchars($kategori->nama_kategori) }}" {{ $buku->kategori_id == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama_kategori }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Rak</label>
        <input type="text" name="rak" id="rak_input" class="form-control bg-light" readonly value="{{ $buku->rak }}" placeholder="Otomatis terisi berdasarkan kategori...">
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ $buku->stok }}" required>
    </div>
    <div class="mb-3">
        <label>Cover Buku</label>
        @if($buku->cover)
            <div class="mb-2">
                <img src="{{ asset('storage/covers/'.$buku->cover) }}" style="max-height:150px; border-radius: 8px;" id="old-cover-preview">
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="hapus_cover" value="1" id="hapus_cover">
                <label class="form-check-label text-danger" for="hapus_cover">
                    Hapus cover
                </label>
            </div>
        @endif
        <input type="file" name="cover" id="cover" accept="image/*" class="form-control" onchange="previewImage()">
        <img id="cover-preview" class="img-fluid mt-2 d-none" style="max-height: 150px; border-radius: 8px;">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="/perpustakaan/buku" class="btn btn-secondary">Kembali</a>
</form>

<script>
async function updateRak() {
    const select = document.getElementById('kategori_select');
    const kategoriId = select.value;
    const inputRak = document.getElementById('rak_input');

    if (!kategoriId) {
        inputRak.value = '';
        return;
    }

    try {
        const response = await fetch(`/perpustakaan/kategori/${kategoriId}/rak-info`);
        if (response.ok) {
            const data = await response.json();
            inputRak.value = data.rak ? data.rak : '-';
        } else {
            inputRak.value = '-';
        }
    } catch (e) {
        console.error(e);
        inputRak.value = '-';
    }
}

function previewImage() {
    const cover = document.querySelector('#cover');
    const preview = document.querySelector('#cover-preview');

    if(cover.files && cover.files[0]) {
        preview.style.display = 'block';
        preview.classList.remove('d-none');
        
        const oFReader = new FileReader();
        oFReader.readAsDataURL(cover.files[0]);

        oFReader.onload = function(oFREvent) {
            preview.src = oFREvent.target.result;
        }
    } else {
        preview.classList.add('d-none');
        preview.src = "";
    }
}

// Call once on page load to set the initial 'Rak' value accurately 
// in case it's missing or out of sync
document.addEventListener("DOMContentLoaded", function() {
    if (!document.getElementById('rak_input').value || document.getElementById('rak_input').value === '-') {
        updateRak();
    }
});
</script>
@endsection
