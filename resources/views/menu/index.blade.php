<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Poppins',sans-serif;background:#f8faf9}
        main{margin-left:82px}
        .menu-image{width:50px;height:50px;object-fit:cover}
        .table tbody tr{transition:.2s}
        .table tbody tr:hover{background:#f8faf9}
        @media(max-width:768px){
            main{margin-left:70px;width:calc(100% - 70px)}
            .container-fluid{padding-left:12px!important;padding-right:12px!important}
            main>.d-flex:first-child{flex-direction:column;align-items:stretch!important;gap:12px}
            h4 {margin-left: 0.5rem;}
            .sub-judul {margin-left: 0.5rem;}
            .tambah {margin: 0 0.5rem;}
            main>.d-flex:first-child>div:first-child h4{font-size:20px}
            main>.d-flex:first-child>div:first-child p{font-size:11px}
            main>.d-flex:first-child>a{width:100%;text-align:center}
            .alert{font-size:12px}
            .card-body{padding:15px!important}
            .card-body form .row{row-gap:12px!important}
            .card-body form .col-md-7,.card-body form .col-md-5{width:100%}
            .card-body form .col-md-5{text-align:left!important}
            .table-responsive{width:100%;max-width:100%;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch}
            .table-responsive .table{min-width:950px;margin-bottom:0}
            .table-responsive th,.table-responsive td{white-space:nowrap}
            .table-responsive td:nth-child(6){white-space:normal}
            .card-footer{padding:12px!important}
            .card-footer>.d-flex{align-items:flex-start!important;gap:12px;flex-direction:column}
            .card-footer>div>small{font-size:11px}
            .card-footer>div>div{max-width:100%;overflow-x:auto}
            .pagination{margin-bottom:0;flex-wrap:nowrap}
        }
        @media(max-width:576px){
            .container-fluid{padding-top:12px!important}
            main>.d-flex:first-child{margin-bottom:15px!important}
            main>.d-flex:first-child>div:first-child h4{font-size:18px}
            main>.d-flex:first-child>div:first-child p{font-size:10px}
            main>.d-flex:first-child>a{font-size:12px;padding:9px 12px!important}
            .alert{font-size:11px;padding:10px 12px}
            .card-body{padding:12px!important}
            .input-group-text,.form-control,.input-group .btn{font-size:12px}
            .table-responsive .table{min-width:900px}
            .table-responsive th,.table-responsive td{font-size:11px}
            .menu-image{width:45px;height:45px}
            .card-footer>.d-flex{gap:8px}
            .card-footer>div>small{font-size:10px}
            .pagination .page-link{font-size:11px;padding:5px 9px}
        }
        @media(max-width:400px){
            main{margin-left:70px;width:calc(100% - 70px)}
            .container-fluid{padding-left:8px!important;padding-right:8px!important}
            main>.d-flex:first-child>div:first-child h4{font-size:17px}
            main>.d-flex:first-child>div:first-child p{font-size:9px}
            .card-body{padding:10px!important}
            .table-responsive .table{min-width:850px}
            .table-responsive th,.table-responsive td{font-size:10px}
            .menu-image{width:42px;height:42px}
            .pagination .page-link{font-size:10px;padding:4px 7px}
        }
    </style>
</head>
<body>
<div class="container-fluid py-3 px-4">
    @include('layouts.sidebar_admin')
    <main>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-semibold mb-1">Kelola Menu</h4>
                <p class="sub-judul text-secondary small mb-0">
                    Kelola daftar menu, harga, stok, dan informasi menu.
                </p>
            </div>
            <a href="{{ route('admin.menu.create') }}" class="tambah btn btn-success rounded-3 px-3">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Menu
            </a>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 border-bottom">
                <form action="{{ route('admin.menu') }}" method="GET">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-7">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-search text-secondary"></i>
                                </span>
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Cari nama menu...">
                                <button class="btn btn-success" type="submit">
                                    Cari
                                </button>
                            </div>
                        </div>
                        <div class="col-md-5 text-md-end">
                            <span class="text-secondary small">
                                Total Menu:
                                <strong class="text-dark">{{ $menu->total() }}</strong>
                            </span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center text-secondary fw-semibold small py-3 px-4">NO</th>
                            <th class="text-secondary fw-semibold small py-3">MENU</th>
                            <th class="text-secondary fw-semibold small py-3">HARGA</th>
                            <th class="text-center text-secondary fw-semibold small py-3">STOK</th>
                            <th class="text-center text-secondary fw-semibold small py-3">GAMBAR</th>
                            <th class="text-secondary fw-semibold small py-3">DESKRIPSI</th>
                            <th class="text-center text-secondary fw-semibold small py-3 px-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menu as $item)
                            <tr>
                                <td class="text-center px-4 text-secondary">
                                    {{ $menu->firstItem() + $loop->index }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $item->nama_menu }}
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-semibold text-success">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($item->stok > 10)
                                        <span class="badge rounded-pill text-bg-success px-3 py-2">
                                            {{ $item->stok }} Stok
                                        </span>
                                    @elseif ($item->stok > 0)
                                        <span class="badge rounded-pill text-bg-warning px-3 py-2">
                                            {{ $item->stok }} Stok
                                        </span>
                                    @else
                                        <span class="badge rounded-pill text-bg-danger px-3 py-2">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($item->gambar)
                                        <img src="{{ asset('images/' . $item->gambar) }}" alt="{{ $item->nama_menu }}" class="menu-image rounded-3 shadow-sm">
                                    @else
                                        <div class="d-inline-flex justify-content-center align-items-center bg-light text-secondary rounded-3" style="width:50px;height:50px;">
                                            <i class="bi bi-image fs-5"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-secondary small" style="max-width:260px;">
                                        {{ $item->deskripsi ?: '-' }}
                                    </div>
                                </td>
                                <td class="text-center px-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.menu.edit', $item->id) }}" class="btn btn-light border rounded-3" title="Edit">
                                            <i class="bi bi-pencil-square text-success"></i>
                                        </a>
                                        <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light border rounded-3" title="Hapus" onclick="return confirm('Yakin ingin menghapus menu ini?')">
                                                <i class="bi bi-trash text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-secondary">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        <div class="fw-semibold">
                                            Belum ada data menu
                                        </div>
                                        <small>
                                            Data menu yang ditambahkan akan muncul di sini.
                                        </small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0 px-4 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-secondary">
                        Menampilkan
                        {{ $menu->firstItem() ?? 0 }}
                        -
                        {{ $menu->lastItem() ?? 0 }}
                        dari
                        {{ $menu->total() }}
                        menu
                    </small>
                    <div>
                        {{ $menu->links() }}
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>