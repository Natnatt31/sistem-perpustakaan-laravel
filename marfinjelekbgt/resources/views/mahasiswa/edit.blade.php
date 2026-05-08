<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <style>
        body {
            background-color: #F8F8F8;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 600px;
            padding: 20px;
            background-color: white;
            margin: 20px auto;
            box-shadow: 1px 0px 10px, -1px 0px 10px;
        }

        h1 {
            text-align: center;
            font-family: Cambria, "Times New Roman", serif;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"], input[type="date"], input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }

        .btn {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 5px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Mahasiswa</h1>

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" onsubmit="return validateForm()">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nim">NIM:</label>
                <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required>
                @error('nim')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required>
                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tempat_lahir">Tempat Lahir:</label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}" required>
                @error('tempat_lahir')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir:</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->format('Y-m-d') : '') }}" required>
                @error('tanggal_lahir')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="fakultas">Fakultas:</label>
                <input type="text" id="fakultas" name="fakultas" value="{{ old('fakultas', $mahasiswa->fakultas) }}" required>
                @error('fakultas')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan:</label>
                <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required>
                @error('jurusan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="ipk">IPK:</label>
                <input type="number" id="ipk" name="ipk" step="0.01" min="0" max="4" value="{{ old('ipk', $mahasiswa->ipk) }}" required placeholder="0.00">
                @error('ipk')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script>
        function validateForm() {
            const nim = document.getElementById('nim').value.trim();
            const nama = document.getElementById('nama').value.trim();
            const tempatLahir = document.getElementById('tempat_lahir').value.trim();
            const tanggalLahir = document.getElementById('tanggal_lahir').value;
            const fakultas = document.getElementById('fakultas').value.trim();
            const jurusan = document.getElementById('jurusan').value.trim();
            const ipk = parseFloat(document.getElementById('ipk').value);

            // NIM validation
            if (nim === '') {
                alert('NIM harus diisi');
                return false;
            }

            // Nama validation
            if (nama === '') {
                alert('Nama harus diisi');
                return false;
            }

            // Tempat lahir validation
            if (tempatLahir === '') {
                alert('Tempat lahir harus diisi');
                return false;
            }

            // Tanggal lahir validation
            if (tanggalLahir === '') {
                alert('Tanggal lahir harus diisi');
                return false;
            }

            // Fakultas validation
            if (fakultas === '') {
                alert('Fakultas harus diisi');
                return false;
            }

            // Jurusan validation
            if (jurusan === '') {
                alert('Jurusan harus diisi');
                return false;
            }

            // IPK validation
            if (isNaN(ipk) || ipk < 0 || ipk > 4) {
                alert('IPK harus antara 0.00 sampai 4.00');
                return false;
            }

            return confirm('Apakah Anda yakin ingin mengupdate data mahasiswa ini?');
        }

        // Auto-format IPK input
        document.getElementById('ipk').addEventListener('input', function(e) {
            let value = parseFloat(e.target.value);
            if (!isNaN(value)) {
                e.target.value = value.toFixed(2);
            }
        });
    </script>
</body>
</html>
