<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Kasir Kelapa Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{font-family:'Poppins',sans-serif}
        body{margin:0;padding:0;background-color:#f8f9fa}
        .main-content{margin-left:82px;min-height:100vh}
        .page-title{font-size:25px;font-weight:700;color:#212529}
        .page-subtitle{font-size:13px;color:#6c757d}
        .stat-card{border:0;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.05)}
        .stat-icon{width:45px;height:45px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px}
        .table-card{border:0;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.05);overflow:hidden}
        .table thead th{font-size:12px;font-weight:600;color:#6c757d;background-color:#f8f9fa;padding:15px 16px;white-space:nowrap}
        .table tbody td{font-size:13px;padding:16px;vertical-align:middle}
        .table tbody tr:last-child td{border-bottom:0}
        .menu-image{width:45px;height:45px;object-fit:cover;border-radius:10px;flex-shrink:0}
        .menu-list{max-width:280px}
        .menu-item{line-height:1.5}
        .search-box{width:100%}
        .search-box .form-control{border-radius:10px 0 0 10px;font-size:13px}
        .search-box .btn{border-radius:0 10px 10px 0}
        .badge{font-size:11px;font-weight:500;padding:7px 11px}
        .empty-state{padding:60px 20px;text-align:center}
        .empty-state i{font-size:50px;color:#adb5bd}
        .empty-state h6{margin-top:15px;font-weight:600;color:#495057}
        .empty-state p{font-size:13px;color:#6c757d}
        @media(max-width:992px){
            .main-content{margin-left:82px}
            .table-responsive{overflow-x:auto}
            .stat-card{margin-bottom:10px}
        }
        @media(max-width:768px){
            main{margin-left:70px;width:calc(95% - 70px)}
            .header-section{flex-direction:column;align-items:flex-start!important;gap:10px}
            .page-title{font-size:21px}
            .search-section{display:block}
            .search-section>div:first-child{margin-bottom:15px!important}
            .search-section form .row{--bs-gutter-y:.75rem}
            .search-section form .col-md-6,.search-section form .col-xl-3{width:100%}
            .search-section form .col-12{display:flex;flex-direction:column;gap:8px}
            .search-section form .col-12 .dropdown,
            .search-section form .col-12 .dropdown .btn,
            .search-section form .col-12>button{width:100%}
            .search-section form .col-12 .dropdown .btn{justify-content:center}
            .dropdown-menu{width:100%}
            .table-card .card-body{padding:15px!important}
            .table-responsive{margin-left:-15px;margin-right:-15px;padding-left:15px;padding-right:15px}
            .table{min-width:1000px}
            .empty-state{padding:45px 15px}
            .empty-state p{font-size:12px}
            .table-responsive+*{}
            .table-responsive .d-flex.justify-content-between{flex-direction:column;align-items:flex-start!important;gap:15px}
            .table-responsive .pagination{margin-bottom:0;flex-wrap:wrap}
            #successAlert{left:15px!important;right:15px!important;margin:0!important;top:15px!important;width:auto}
        }
        @media(max-width:576px){
            .main-content{padding:12px!important;padding-top:72px!important}
            .page-title{font-size:20px}
            .page-subtitle{font-size:12px}
            .header-section{margin-bottom:20px!important}
            .header-section>.text-secondary{font-size:12px!important}
            .stat-card .card-body{padding:15px!important}
            .stat-icon{width:42px;height:42px;font-size:18px}
            .stat-card .fs-4{font-size:1.25rem!important}
            .stat-card .fs-5{font-size:1.05rem!important}
            .table-card{border-radius:12px}
            .table-card .card-body{padding:12px!important}
            .search-section h5{font-size:16px}
            .search-section .small{font-size:11px}
            .form-label{font-size:12px!important}
            .form-control,.form-select,.input-group-text{font-size:12px}
            .search-section form .col-12{margin-top:8px!important}
            .search-section form .btn{font-size:12px!important}
            .table-responsive{margin-left:-12px;margin-right:-12px;padding-left:12px;padding-right:12px}
            .pagination .page-link{font-size:12px;padding:6px 10px}
            .empty-state i{font-size:42px}
            .empty-state h6{font-size:14px}
        }
    </style>
</head>
<body>
    @include('layouts.sidebar_admin')
    <main class="main-content p-4">
        @if(session('success'))
            <div id="successAlert" class="position-fixed top-0 end-0 m-4 alert alert-success shadow-sm border-0 d-flex align-items-center" style="z-index:9999;">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(now()->month === 12)
            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-3"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold mb-1">Peringatan Penghapusan Dataset</div>
                    <div class="small">
                        Saat ini sudah memasuki bulan Desember.
                        Seluruh data transaksi tahun {{ now()->year }}
                        akan dihapus secara permanen dari database pada
                        <strong>1 Januari {{ now()->year + 1 }}</strong>.
                        Pastikan Anda telah mengunduh dataset transaksi tahun ini sebelum pergantian tahun.
                    </div>
                    <a href="{{ route('kasir.riwayat.download', ['bulan' => 'semua', 'tahun' => now()->year]) }}" class="btn btn-warning btn-sm mt-3">
                        <i class="bi bi-download me-1"></i>
                        Unduh Dataset {{ now()->year }}
                    </a>
                </div>
            </div>
        @endif
        <div class="header-section d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-1">Riwayat Transaksi</h1>
                <div class="page-subtitle">Lihat riwayat transaksi yang telah selesai dan dibatalkan</div>
            </div>
            <div class="text-secondary small">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="bi bi-receipt"></i></div>
                        <div>
                            <div class="small text-secondary mb-1">Total Transaksi</div>
                            <div class="fs-4 fw-bold">{{ $transaksi->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="bi bi-check-circle"></i></div>
                        <div>
                            <div class="small text-secondary mb-1">Transaksi Selesai</div>
                            <div class="fs-4 fw-bold">{{ $transaksi->where('status', 'Selesai')->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3"><i class="bi bi-x-circle"></i></div>
                        <div>
                            <div class="small text-secondary mb-1">Transaksi Dibatalkan</div>
                            <div class="fs-4 fw-bold">{{ $transaksi->where('status', 'Dibatalkan')->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="bi bi-cash-stack"></i></div>
                        <div>
                            <div class="small text-secondary mb-1">Total Nilai Transaksi</div>
                            <div class="fs-5 fw-bold">Rp{{ number_format($transaksi->where('status', 'Selesai')->sum('total_harga'), 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card table-card">
            <div class="card-body p-4">
                <div class="search-section mb-4">
                    <div class="mb-3">
                        <h5 class="fw-bold mb-1">Riwayat Penjualan</h5>
                        <div class="small text-secondary">Transaksi dengan status selesai dan dibatalkan</div>
                    </div>
                    <form action="{{ route('admin.transaksi') }}" method="GET" class="w-100">
                        <div class="row g-2">
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label small fw-semibold mb-1">Bulan Transaksi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-calendar3 text-secondary"></i></span>
                                    <input type="month" name="bulan" class="form-control" value="{{ $bulan }}">
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label small fw-semibold mb-1">Nomor Transaksi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-receipt text-secondary"></i></span>
                                    <input type="text" name="kode_transaksi" class="form-control" placeholder="Cari nomor transaksi..." value="{{ request('kode_transaksi') }}">
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                                <select name="metode_pembayaran" class="form-select">
                                    <option value="">Semua metode pembayaran</option>
                                    <option value="Cash" {{ request('metode_pembayaran') === 'Cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="QRIS" {{ request('metode_pembayaran') === 'QRIS' ? 'selected' : '' }}>QRIS</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label small fw-semibold mb-1">Tanggal Transaksi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-calendar3 text-secondary"></i></span>
                                    <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label small fw-semibold mb-1">Status Transaksi</label>
                                <select name="status" class="form-select">
                                    <option value="">Semua status</option>
                                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Dibatalkan" {{ request('status') === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </div>
                            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                <div class="dropdown">
                                    <button class="btn btn-success dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size:13px;border-radius:10px;">
                                        <i class="bi bi-download"></i>
                                        Unduh Dataset
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('kasir.riwayat.download', array_merge(request()->query(), ['bulan' => 'semua'])) }}">
                                                <i class="bi bi-calendar3 me-2"></i>
                                                Unduh Semua Bulan
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        @php
                                            $namaBulan = [
                                                1 => 'Januari',2 => 'Februari',3 => 'Maret',4 => 'April',
                                                5 => 'Mei',6 => 'Juni',7 => 'Juli',8 => 'Agustus',
                                                9 => 'September',10 => 'Oktober',11 => 'November',12 => 'Desember',
                                            ];
                                        @endphp
                                        @foreach($namaBulan as $nomor => $nama)
                                            <li>
                                                <a class="dropdown-item" href="{{ route('kasir.riwayat.download', array_merge(request()->query(), ['bulan' => $bulanTahun . '-' . str_pad($nomor, 2, '0', STR_PAD_LEFT)])) }}">
                                                    <i class="bi bi-calendar-month me-2"></i>
                                                    {{ $nama }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <button type="button" id="resetSearch" class="btn btn-light border d-flex align-items-center gap-2" style="font-size:13px;border-radius:10px;">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset
                                </button>
                                <button type="submit" class="btn btn-primary d-flex align-items-center gap-2" style="font-size:13px;border-radius:10px;">
                                    <i class="bi bi-search"></i>
                                    Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>NO. TRANSAKSI</th>
                                <th>MENU</th>
                                <th class="text-end">TOTAL</th>
                                <th class="text-center">METODE PEMBAYARAN</th>
                                <th class="text-center">WAKTU</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $item)
                                @php
                                    $menuTransaksi = collect($item->menu ?? []);
                                @endphp
                                <tr>
                                    <td><span class="fw-semibold text-primary">#{{ $item->kode_transaksi }}</span></td>
                                    <td>
                                        <div class="menu-list">
                                            @forelse($menuTransaksi as $menu)
                                                <div class="menu-item d-flex align-items-center {{ !$loop->last ? 'mb-2' : '' }}">
                                                    <div class="menu-image bg-light d-flex align-items-center justify-content-center me-2">
                                                        <i class="bi bi-cup-straw text-secondary"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $menu['nama_menu'] ?? 'Menu tidak tersedia' }}</div>
                                                        <div class="small text-secondary">{{ $menu['jumlah'] ?? 0 }} × Rp{{ number_format($menu['harga'] ?? 0, 0, ',', '.') }}</div>
                                                    </div>
                                                </div>
                                            @empty
                                                <span class="text-secondary">Menu tidak tersedia</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="text-end"><span class="fw-semibold">Rp{{ number_format($item->total_harga, 0, ',', '.') }}</span></td>
                                    <td class="text-center">
                                        @if($item->metode_pembayaran === 'Cash')
                                            <span class="badge rounded-pill text-bg-success"><i class="bi bi-cash me-1"></i>Cash</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-info"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="fw-semibold">{{ $item->tanggal->format('H:i') }}</div>
                                        <div class="small text-secondary">{{ $item->tanggal->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="text-center">
                                        @if($item->status === 'Selesai')
                                            <span class="badge rounded-pill text-bg-success"><i class="bi bi-check-circle me-1"></i>Selesai</span>
                                        @elseif($item->status === 'Dibatalkan')
                                            <span class="badge rounded-pill text-bg-danger"><i class="bi bi-x-circle me-1"></i>Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.riwayat.detail', $item->id) }}" class="btn btn-light border rounded-3" title="Detail">
                                                <i class="bi bi-eye text-primary"></i>
                                            </a>
                                            <form action="{{ route('admin.transaksi.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light border rounded-3" title="Hapus" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                    <i class="bi bi-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="bi bi-clock-history"></i>
                                            <h6>Belum Ada Riwayat Transaksi</h6>
                                            <p class="mb-0">Belum terdapat transaksi yang selesai atau dibatalkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if($transaksi->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="small text-secondary">
                                Menampilkan {{ $transaksi->firstItem() }} sampai {{ $transaksi->lastItem() }}
                                dari {{ $transaksi->total() }} transaksi
                            </div>
                            <div>
                                {{ $transaksi->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(function(){
            const alert=document.getElementById('successAlert');
            if(alert) alert.remove();
        },2500);
    </script>
    <script>
        document.getElementById('resetSearch').addEventListener('click', function () {
            window.location.href = "{{ route('admin.transaksi') }}";
        });
    </script>
</body>
</html>