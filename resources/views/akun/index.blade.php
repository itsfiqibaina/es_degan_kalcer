<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Poppins',sans-serif}
        @media(max-width:768px){
            main{margin-left:70px;width:calc(95% - 70px)}
            main>.container-fluid{padding:15px!important}
            main>.container-fluid>.d-flex:first-child{flex-direction:column;align-items:stretch!important;gap:15px!important;margin-bottom:20px!important}
            main>.container-fluid>.d-flex:first-child h4{font-size:19px}
            main>.container-fluid>.d-flex:first-child p{font-size:12px}
            main>.container-fluid>.d-flex:first-child>a{width:100%;text-align:center}
            .alert{font-size:12px}
            .card{border-radius:14px!important}
            .table-responsive{overflow-x:auto;-webkit-overflow-scrolling:touch}
            .table{min-width:650px}
            .table th{font-size:12px;white-space:nowrap}
            .table td{font-size:12px;white-space:nowrap}
            .table th,.table td{padding-top:12px!important;padding-bottom:12px!important}
            .table th:first-child,.table td:first-child{padding-left:15px!important}
            .table th:last-child,.table td:last-child{padding-right:15px!important}
            .table td:nth-child(2){white-space:normal;min-width:230px}
            .table td:nth-child(2) .fw-semibold{font-size:12px;word-break:break-word}
            .table td:nth-child(3){text-align:center}
            .table td:nth-child(4){text-align:center}
            .table td:nth-child(5){min-width:100px}
            .table td:nth-child(5) .d-flex{gap:5px!important}
            .table td:nth-child(5) .btn{width:34px;height:34px;padding:0;display:inline-flex;align-items:center;justify-content:center}
            .pagination{flex-wrap:wrap;justify-content:center}
            .pagination .page-link{font-size:12px;padding:6px 10px}
            .card-body>.d-flex.justify-content-end{justify-content:center!important}
            .modal-dialog{margin-left:15px;margin-right:15px}
            .modal-body{padding:20px!important}
            .modal-body p.fw-semibold{word-break:break-word}
        }
        @media(max-width:576px){
            main>.container-fluid{padding:12px!important}
            main>.container-fluid>.d-flex:first-child h4{font-size:18px}
            .table{min-width:620px}
            .table td:nth-child(2){min-width:210px}
            .table td:nth-child(2) .gap-3{gap:10px!important}
            .table td:nth-child(2) .rounded-circle{width:36px!important;height:36px!important}
            .table td:nth-child(2) .rounded-circle i{font-size:14px}
            .table td:nth-child(3) .badge{font-size:10px;padding:6px 10px!important}
            .card-body>.d-flex.justify-content-end{padding:12px!important}
            .pagination .page-link{padding:5px 9px}
        }
    </style>
</head>
<body class="bg-light">
@include('layouts.sidebar_admin')

<main class="min-vh-100" style="margin-left:82px;">
    <div class="container-fluid p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Kelola Akun Kasir</h4>
                <p class="text-secondary mb-0">Kelola data akun kasir yang dapat mengakses sistem.</p>
            </div>
            <a href="{{ route('admin.kelolaakun.create') }}" class="btn btn-success rounded-3 px-4">
                <i class="bi bi-person-plus-fill me-2"></i>
                Tambah Akun
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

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
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="py-3">Email</th>
                                <th class="py-3">Role</th>
                                <th class="py-3">Dibuat</th>
                                <th class="text-center py-3 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($akunKasir as $index => $akun)
                                <tr>
                                    <td class="px-4">{{ $akunKasir->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $akun->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                            {{ ucfirst($akun->role) }}
                                        </span>
                                    </td>
                                    <td class="text-secondary">
                                        {{ $akun->created_at ? $akun->created_at->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="text-center px-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.kelolaakun.edit', $akun->id) }}" class="btn btn-sm btn-outline-primary rounded-3" title="Ubah">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-3" data-bs-toggle="modal" data-bs-target="#hapusAkun{{ $akun->id }}" title="Hapus">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="hapusAkun{{ $akun->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                        <div class="modal-content border-0 rounded-4 shadow">
                                            <form action="{{ route('admin.kelolaakun.destroy', $akun->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-body text-center p-4">
                                                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:60px;height:60px;">
                                                        <i class="bi bi-trash3 fs-4"></i>
                                                    </div>
                                                    <h5 class="fw-bold">Hapus Akun?</h5>
                                                    <p class="text-secondary mb-1">Akun berikut akan dihapus:</p>
                                                    <p class="fw-semibold mb-4">{{ $akun->email }}</p>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-light rounded-3 w-50" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger rounded-3 w-50">Hapus</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-secondary">
                                            <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                                            <div class="fw-semibold">Belum ada akun kasir</div>
                                            <small>Silakan tambahkan akun kasir terlebih dahulu.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($akunKasir->hasPages())
                    <div class="d-flex justify-content-end p-3 border-top">
                        {{ $akunKasir->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>