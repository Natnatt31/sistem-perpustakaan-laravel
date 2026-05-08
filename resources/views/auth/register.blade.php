<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Admin Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }
        .register-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        .register-header {
            background-color: #212529;
            color: #fff;
            padding: 30px 20px;
            text-align: center;
        }
        .register-header h4 {
            margin: 0;
            font-weight: 600;
        }
        .register-body {
            padding: 40px 30px;
            background-color: #fff;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
        }
        .btn-primary {
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        .footer-link {
            text-align: center;
            margin-top: 20px;
        }
        .footer-link a {
            text-decoration: none;
            color: #0d6efd;
        }
        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 d-flex justify-content-center">
            <div class="card register-card">
                <div class="register-header">
                    <img src="{{ asset('images/logo.png') }}" alt="LibAdmin Logo" style="height: 50px; margin-bottom: 10px; filter: brightness(0) invert(1);">
                    <h4>Daftar Akun Baru</h4>
                    <p class="mb-0 mt-2 text-white-50">Lengkapi data di bawah ini untuk mendaftar</p>
                </div>
                <div class="card-body register-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" style="border-radius: 8px;">
                            <ul class="mb-0 text-start">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label text-muted fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap Anda" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-muted fw-bold">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan alamat email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label text-muted fw-bold">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Buat password baru" required>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label text-muted fw-bold">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                        </div>

                        <div class="d-grid gap-2 mt-2">
                            <button type="submit" class="btn btn-primary">Daftar</button>
                        </div>
                    </form>
                    
                    <div class="footer-link">
                        <small class="text-muted">Sudah punya akun? <a href="/login">Login di sini</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.css"></script>
</body>
</html>
