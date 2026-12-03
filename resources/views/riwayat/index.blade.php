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
        * {
            font-family: 'Poppins', sans-serif;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .main-content {
            margin-left: 82px;
            min-height: 100vh;
        }
        .page-title {
            font-size: 25px;
            font-weight: 700;
            color: #212529;
        }
        .page-subtitle {
            font-size: 13px;
            color: #6c757d;
        }
        .stat-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }
        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .table-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .table thead th {
            font-size: 12px;
            font-weight: 600;
            color: #6c757d;
            background-color: #f8f9fa;
            padding: 15px 16px;
            white-space: nowrap;
        }
        .table tbody td {
            font-size: 13px;
            padding: 16px;
            vertical-align: middle;
        }
        .table tbody tr:last-child td {
            border-bottom: 0;
        }
        .menu-list {
            min-width: 220px;
        }
        .menu-item {
            margin-bottom: 6px;
        }
        .menu-item:last-child {
            margin-bottom: 0;
        }
        .menu-name {
            font-weight: 600;
            color: #212529;
        }
        .menu-detail {
            font-size: 11px;
            color: #6c757d;
        }
        .search-box {
            max-width: 300px;
        }
        .search-box .form-control {
            border-radius: 10px 0 0 10px;
            font-size: 13px;
        }
        .search-box .btn {
            border-radius: 0 10px 10px 0;
        }
        .badge {
            font-size: 11px;
            font-weight: 500;
            padding: 7px 11px;
        }
        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 8px;
        }
        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }
        .empty-state i {
            font-size: 50px;
            color: #adb5bd;
        }
        .empty-state h6 {
            margin-top: 15px;
            font-weight: 600;
            color: #495057;
        }
        .empty-state p {
            font-size: 13px;
            color: #6c757d;
        }
        @media (max-width: 992px) {
            .main-content {
                margin-left: 82px;
            }
            .table-responsive {
                overflow-x: auto;
            }
            .stat-card {
                margin-bottom: 10px;
            }
        }
        @media (max-width: 576px) {
            .main-content {
                margin-left: 82px;
                padding: 15px !important;
            }
            .page-title {
                font-size: 21px;
            }
            .search-box {
                max-width: 100%;
                width: 100%;
            }
            .header-section {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 15px;
            }
            .search-section {
                flex-direction: column;
                align-items: stretch !important;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    @include('layouts.sidebar_kasir')

    <main class="main-content p-4">
        @if(session('success'))
            <div id="successAlert" class="position-fixed top-0 end-0 m-4 alert alert-success shadow-sm border-0 d-flex align-items-center" style="z-index:9999;">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="header-section d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-1">Riwayat Transaksi</h1>
                <div class="page-subtitle">
                    Lihat riwayat transaksi yang telah selesai dan dibatalkan
                </div>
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
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                            <i class="bi bi-receipt"></i>
                        </div>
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
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="small text-secondary mb-1">Transaksi Selesai</div>
                            <div class="fs-4 fw-bold">
                                {{ $transaksi->where('status', 'Selesai')->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                            <i class="bi bi-x-circle"></i>
                        </div>
                        <div>
                            <div class="small text-secondary mb-1">Transaksi Dibatalkan</div>
                            <div class="fs-4 fw-bold">
                                {{ $transaksi->where('status', 'Dibatalkan')->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div>
                            <div class="small text-secondary mb-1">Total Nilai Transaksi</div>
                            <div class="fs-5 fw-bold">
                                Rp{{ number_format($transaksi->where('status', 'Selesai')->sum('total_harga'), 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card table-card">
            <div class="card-body p-4">
                <div class="search-section d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Riwayat Penjualan</h5>
                        <div class="small text-secondary">
                            Transaksi dengan status selesai dan dibatalkan
                        </div>
                    </div>

                    <form action="{{ route('kasir.riwayat') }}" method="GET" class="search-box">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari transaksi..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">NO. TRANSAKSI</th>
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
                                <tr>
                                    <td class="text-center">
                                        <span class="fw-semibold text-primary">
                                            #{{ $item->kode_transaksi }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="menu-list">
                                            @if(!empty($item->menu) && is_array($item->menu))
                                                @foreach($item->menu as $menu)
                                                    <div class="menu-item">
                                                        <div class="menu-name">
                                                            {{ $menu['nama_menu'] ?? 'Menu tidak tersedia' }}
                                                        </div>
                                                        <div class="menu-detail">
                                                            {{ $menu['jumlah'] ?? 0 }} ×
                                                            Rp{{ number_format($menu['harga'] ?? 0, 0, ',', '.') }}
                                                            =
                                                            Rp{{ number_format($menu['subtotal'] ?? 0, 0, ',', '.') }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-secondary">
                                                    Menu tidak tersedia
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-semibold">
                                            Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($item->metode_pembayaran === 'Cash')
                                            <span class="badge rounded-pill text-bg-success">
                                                <i class="bi bi-cash me-1"></i>
                                                Cash
                                            </span>
                                        @elseif($item->metode_pembayaran === 'QRIS')
                                            <span class="badge rounded-pill text-bg-info">
                                                <i class="bi bi-qr-code me-1"></i>
                                                QRIS
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="fw-semibold">
                                            {{ $item->tanggal ? $item->tanggal->format('H:i') : '-' }}
                                        </div>
                                        <div class="small text-secondary">
                                            {{ $item->tanggal ? $item->tanggal->format('d/m/Y') : '-' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if($item->status === 'Selesai')
                                            <span class="badge rounded-pill text-bg-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Selesai
                                            </span>
                                        @elseif($item->status === 'Dibatalkan')
                                            <span class="badge rounded-pill text-bg-danger">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('kasir.riwayat.detail', $item->id) }}" class="btn btn-sm btn-outline-success btn-action" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="bi bi-clock-history"></i>
                                            <h6>Belum Ada Riwayat Transaksi</h6>
                                            <p class="mb-0">
                                                Belum terdapat transaksi yang selesai atau dibatalkan.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(function() {
            const alert = document.getElementById('successAlert');
            if (alert) {
                alert.remove();
            }
        }, 2500);
    </script>
</body>
</html>