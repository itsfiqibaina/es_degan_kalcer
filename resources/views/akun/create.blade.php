<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @media(max-width:768px){
            main{margin-left:70px;width:calc(95% - 70px)}
            main>.container-fluid{padding:15px!important}
            main>.container-fluid>.mb-4 h4{font-size:19px}
            main>.container-fluid>.mb-4 p{font-size:12px}
            .alert{font-size:12px}
            .alert .fw-semibold{font-size:13px}
            .card{border-radius:14px!important}
            .card-body{padding:20px!important}
            .form-label{font-size:13px}
            .form-control{font-size:13px;padding:10px 12px}
            .text-secondary{font-size:11px}
            form .mb-4{margin-bottom:20px!important}
            form>.d-flex.justify-content-end{flex-direction:column-reverse;gap:10px!important}
            form>.d-flex.justify-content-end .btn{width:100%;padding-top:10px!important;padding-bottom:10px!important}
        }
        @media(max-width:576px){
            main>.container-fluid{padding:12px!important}
            main>.container-fluid>.mb-4{margin-bottom:20px!important}
            main>.container-fluid>.mb-4 h4{font-size:18px}
            main>.container-fluid>.mb-4 p{font-size:11px}
            .card-body{padding:16px!important}
            .form-label{font-size:12px}
            .form-control{font-size:12px;padding:9px 11px}
            .alert{font-size:11px}
            .alert .fw-semibold{font-size:12px}
            form .mb-4{margin-bottom:18px!important}
            form>.d-flex.justify-content-end .btn{font-size:12px}
        }
    </style>
</head>
<body class="bg-light" style="font-family: 'Poppins', sans-serif;">

@include('layouts.sidebar_admin')

<main class="min-vh-100" style="margin-left: 82px;">
    <div class="container-fluid p-4">
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Tambah Akun Kasir</h4>
            <p class="text-secondary mb-0">Buat akun baru yang dapat digunakan oleh kasir.</p>
        </div>
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <div class="fw-semibold mb-1">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    Terjadi kesalahan
                </div>
                <ul class="mb-0 ps-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.kelolaakun.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control rounded-3"
                            placeholder="Masukkan email kasir"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control rounded-3"
                            placeholder="Masukkan password"
                            minlength="6"
                            required
                        >
                        <small class="text-secondary">
                            Password minimal 6 karakter.
                        </small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control rounded-3"
                            placeholder="Ulangi password"
                            minlength="6"
                            required
                        >
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.kelolaakun') }}" class="btn btn-light rounded-3 px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-success rounded-3 px-4">
                            <i class="bi bi-person-plus-fill me-2"></i>
                            Tambah Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>