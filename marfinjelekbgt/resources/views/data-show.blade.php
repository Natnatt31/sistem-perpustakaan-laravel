<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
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

        .detail-row {
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }

        .value {
            display: inline-block;
        }

        .btn {
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 5px;
            border: none;
            cursor: pointer;
            color: white;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .btn-secondary {
            background-color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detail Mahasiswa</h1>

        <div class="detail-row">
            <span class="label">NIM:</span>
            <span class="value">{{ $mahasiswa->nim }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Nama:</span>
            <span class="value">{{ $mahasiswa->nama }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Tempat Lahir:</span>
            <span class="value">{{ $mahasiswa->tempat_lahir }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Tanggal Lahir:</span>
            <span class="value">{{ $mahasiswa->tanggal_lahir ? \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->format('d-m-Y') : '-' }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Fakultas:</span>
            <span class="value">{{ $mahasiswa->fakultas }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Jurusan:</span>
            <span class="value">{{ $mahasiswa->jurusan }}</span>
        </div>

        <div class="detail-row">
            <span class="label">IPK:</span>
            <span class="value">{{ $mahasiswa->ipk }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Dibuat:</span>
            <span class="value">{{ $mahasiswa->created_at ? \Carbon\Carbon::parse($mahasiswa->created_at)->format('d-m-Y H:i') : '-' }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Diupdate:</span>
            <span class="value">{{ $mahasiswa->updated_at ? \Carbon\Carbon::parse($mahasiswa->updated_at)->format('d-m-Y H:i') : '-' }}</span>
        </div>

        <a href="{{ route('data.edit', $mahasiswa->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('data.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</body>
</html>
