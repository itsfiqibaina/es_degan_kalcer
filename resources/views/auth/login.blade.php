<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir Kelapa Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f8ff;
            overflow: hidden;
        }

        .login-wrapper {
            min-height: 100vh;
            position: relative;
        }

        .login-card {
            max-width: 1100px;
            min-height: 580px;
            border: 3px solid #1765a9;
            background: rgba(255,255,255,.97);
            z-index: 2;
        }

        .illustration {
            background: linear-gradient(145deg,#f9fbff,#edf5ff);
            min-height: 574px;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            background: #dce9ff;
        }

        .shape-1 {
            width: 420px;
            height: 420px;
            top: -220px;
            right: -100px;
        }

        .shape-2 {
            width: 330px;
            height: 330px;
            bottom: -210px;
            left: -130px;
        }

        .shape-3 {
            width: 100px;
            height: 100px;
            top: 45px;
            left: 20%;
        }

        .dashboard {
            width: 330px;
            height: 205px;
            background: white;
            border: 1px solid #9db8dc;
            box-shadow: 0 .75rem 1.5rem rgba(58,103,161,.12);
        }

        .chart {
            width: 105px;
            height: 105px;
            background: conic-gradient(#6c9ff4 0 105deg,#bdd2f5 105deg 220deg,#e3ecfa 220deg);
        }

        .chart::after {
            content: "";
            position: absolute;
            width: 52px;
            height: 52px;
            background: white;
            border-radius: 50%;
            top: 26px;
            left: 26px;
        }

        .bar {
            width: 12px;
            background: #7ca6ed;
            border-radius: 3px 3px 0 0;
        }

        .person {
            font-size: 100px;
            color: #4b83d8;
        }

        .stats {
            width: 80px;
            height: 55px;
            background: white;
            border: 1px solid #b9cde9;
        }

        @media (max-width: 991.98px) {
            body {
                overflow: auto;
            }

            .illustration {
                display: none !important;
            }

            .login-card {
                max-width: 600px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper d-flex align-items-center justify-content-center p-3">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>

        <div class="login-card w-100 rounded-4 shadow-sm overflow-hidden position-relative">
            <div class="row g-0">
                <div class="col-lg-5 p-4 p-md-5 d-flex flex-column justify-content-center">
                    <div class="small fw-bold text-primary-emphasis mb-5">
                        ES DEGAN KALCER
                    </div>

                    <h1 class="fw-bold text-primary-emphasis mb-1">
                        Login
                    </h1>

                    <p class="text-secondary small mb-4">
                        Selamat datang kembali. Silakan masuk untuk mengakses sistem kasir dan admin.
                    </p>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger small" role="alert">
                            <div class="fw-semibold mb-1">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Terjadi kesalahan:
                            </div>
                            <ul class="mb-0 ps-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST" id="loginForm">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">
                                Email
                            </label>

                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-sm" placeholder="Masukkan email" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-semibold">
                                Password
                            </label>

                            <div class="input-group input-group-sm">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>

                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                    <i class="bi bi-eye" id="passwordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold py-2" id="loginButton">
                                Login
                            </button>
                        </div>
                    </form>
                </div>

                <div class="col-lg-7 illustration position-relative d-flex align-items-center justify-content-center">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>

                    <div class="position-relative" style="width:480px;height:350px;z-index:2;">
                        <div class="dashboard position-absolute rounded-2 p-3 top-50 start-50 translate-middle">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="rounded-circle bg-primary-subtle p-1"></span>
                                <span class="rounded-circle bg-primary-subtle p-1"></span>
                                <span class="rounded-circle bg-primary-subtle p-1"></span>
                                <span class="bg-primary-subtle rounded-pill ms-2" style="width:70px;height:6px;"></span>
                            </div>

                            <div class="d-flex gap-4">
                                <div>
                                    <div class="chart rounded-circle position-relative"></div>

                                    <div class="d-flex align-items-end gap-1 mt-2" style="height:38px;">
                                        <span class="bar" style="height:15px;"></span>
                                        <span class="bar" style="height:28px;"></span>
                                        <span class="bar" style="height:21px;"></span>
                                        <span class="bar" style="height:35px;"></span>
                                    </div>
                                </div>

                                <div class="flex-grow-1 pt-2">
                                    <div class="bg-primary-subtle rounded mb-2" style="height:10px;width:85%;"></div>
                                    <div class="bg-light rounded mb-2" style="height:10px;width:65%;"></div>
                                    <div class="bg-light rounded mb-2" style="height:10px;width:90%;"></div>
                                    <div class="bg-light rounded mb-2" style="height:10px;width:55%;"></div>
                                    <div class="bg-light rounded" style="height:10px;width:75%;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="stats position-absolute bottom-0 start-0 rounded p-2 shadow-sm">
                            <div class="d-flex align-items-end justify-content-center gap-1 h-100">
                                <span class="bar" style="height:18px;"></span>
                                <span class="bar" style="height:28px;"></span>
                                <span class="bar" style="height:23px;"></span>
                                <span class="bar" style="height:34px;"></span>
                            </div>
                        </div>

                        <i class="bi bi-person-standing person position-absolute bottom-0 start-0"></i>
                        <i class="bi bi-person-standing person position-absolute bottom-0 end-0"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');

        togglePassword.addEventListener('click', function () {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            passwordIcon.classList.toggle('bi-eye', !show);
            passwordIcon.classList.toggle('bi-eye-slash', show);
        });

        loginForm.addEventListener('submit', function () {
            loginButton.disabled = true;
            loginButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        });
    </script>
</body>
</html>