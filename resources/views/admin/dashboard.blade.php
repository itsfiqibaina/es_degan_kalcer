<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kelapa Muda Segar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Poppins',sans-serif;background:#fafcfb}
        main{margin-left:82px}
        .chart{height:230px}
        .bar{width:32px;background:#159467;border-radius:5px 5px 0 0}
        .product-img{width:42px;height:42px;object-fit:cover}
        @media(max-width:768px){
            main{margin-left:70px;width:calc(100% - 70px)}
            .container-fluid{padding-left:12px!important;padding-right:12px!important}
            .table-responsive{width:100%;max-width:100%;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch}
            .table-responsive .table{min-width:850px;margin-bottom:0}
            .table-responsive th,.table-responsive td{white-space:nowrap}
            main>.d-flex:first-child{flex-direction:column;align-items:stretch!important;gap:15px}
            main>.d-flex:first-child>div:first-child{min-width:0}
            main>.d-flex:first-child>div:first-child h4{font-size:20px}
            main>.d-flex:first-child>div:first-child .small{font-size:12px}
            main>.d-flex:first-child>div:last-child{justify-content:space-between}
            main>.d-flex:first-child>div:last-child>div{flex:1;min-width:0}
            main>.d-flex:first-child>div:last-child>div>div:last-child{min-width:0}
            main>.d-flex:first-child>div:last-child>div>div:last-child .small{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
            .card-body{padding:15px}
            .chart{height:210px;gap:4px!important;padding-left:4px!important;padding-right:4px!important}
            .chart .bar{width:24px}
            .chart .small{font-size:10px}
            .list-group-item{min-width:0}
            .product-img{width:38px;height:38px;flex-shrink:0}
            .list-group-item>.flex-grow-1{min-width:0}
            .list-group-item>.text-success{white-space:nowrap}
            .row.g-3{--bs-gutter-x:12px}
        }
        @media(max-width:576px){
            body{padding-top:65px}
            .container-fluid{padding-top:12px!important}
            main>.d-flex:first-child>div:last-child{gap:6px!important}
            main>.d-flex:first-child>div:last-child>button{flex-shrink:0}
            main>.d-flex:first-child>div:last-child>div{padding:6px!important}
            main>.d-flex:first-child>div:last-child>div>.bg-success-subtle{padding:7px!important;flex-shrink:0}
            main>.d-flex:first-child>div:last-child>div>div:last-child .small{font-size:10px}
            .card-body{padding:12px}
            .card-body h6{font-size:14px}
            .card-body .text-secondary.small{font-size:11px}
            .fs-4{font-size:1.35rem!important}
            .chart{height:190px}
            .chart .bar{width:20px}
            .chart .small{font-size:9px}
            .product-img{width:36px;height:36px}
            .list-group-item>.text-success{font-size:10px!important}
            .list-group-item .fw-semibold{font-size:11px!important}
            .list-group-item .text-secondary{font-size:10px!important}
            .badge{font-size:10px}
            .table-responsive .table{min-width:800px}
            .table-responsive th,.table-responsive td{font-size:11px}
            main>.card:last-child .btn{font-size:13px}
        }
        @media(max-width:400px){
            body{padding-top:60px}
            main>.d-flex:first-child>div:last-child>div>div:last-child{display:none}
            main>.d-flex:first-child>div:last-child>div{justify-content:center}
            .chart{height:180px}
            .chart .bar{width:17px}
            .chart .small{font-size:8px}
            .table-responsive .table{min-width:760px}
        }
    </style>
</head>
<body>
<div class="container-fluid py-3 px-4">
    @include('layouts.sidebar_admin')
    <main>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="text-secondary small">{{ now()->translatedFormat('d F Y') }}</div>
                <h4 class="fw-bold mb-1">Hallo, Admin! 👋</h4>
                <div class="text-secondary small">Berikut ringkasan penjualan Kelapa Muda Segar hari ini.</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light border position-relative" title="Notifikasi">
                    <i class="bi bi-bell"></i>
                    @if($transaksiHariIni > 0)
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    @endif
                </button>
                <div class="d-flex align-items-center gap-2 bg-white border rounded p-2">
                    <div class="bg-success-subtle rounded-circle p-2">
                        <i class="bi bi-person text-success"></i>
                    </div>
                    <div>
                        <div class="fw-semibold small">{{ session('email', 'Admin') }}</div>
                        <div class="text-secondary small">{{ ucfirst(session('role', 'admin')) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small">Penjualan Hari Ini</span>
                            <span class="bg-success-subtle rounded p-2">
                                <i class="bi bi-cash-stack text-success"></i>
                            </span>
                        </div>
                        <div class="fs-4 fw-bold mt-3">Rp{{ number_format($penjualanHariIni, 0, ',', '.') }}</div>
                        <div class="small mt-2 {{ $persentasePenjualan >= 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-arrow-{{ $persentasePenjualan >= 0 ? 'up' : 'down' }}"></i>
                            {{ number_format(abs($persentasePenjualan), 1, ',', '.') }}% dari kemarin
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small">Transaksi Hari Ini</span>
                            <span class="bg-success-subtle rounded p-2">
                                <i class="bi bi-receipt text-success"></i>
                            </span>
                        </div>
                        <div class="fs-4 fw-bold mt-3">{{ $transaksiHariIni }}</div>
                        <div class="small mt-2 {{ $selisihTransaksi >= 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-arrow-{{ $selisihTransaksi >= 0 ? 'up' : 'down' }}"></i>
                            {{ abs($selisihTransaksi) }} transaksi dari kemarin
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small">Produk Terjual</span>
                            <span class="bg-success-subtle rounded p-2">
                                <i class="bi bi-cup-straw text-success"></i>
                            </span>
                        </div>
                        <div class="fs-4 fw-bold mt-3">{{ $produkTerjualHariIni }}</div>
                        <div class="small text-secondary mt-2">Item terjual hari ini</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small">Stok Menipis</span>
                            <span class="bg-success-subtle rounded p-2">
                                <i class="bi bi-box-seam text-success"></i>
                            </span>
                        </div>
                        <div class="fs-4 fw-bold mt-3">{{ $stokMenipis }}</div>
                        <div class="small {{ $stokMenipis > 0 ? 'text-danger' : 'text-success' }} mt-2">
                            {{ $stokMenipis > 0 ? 'Perlu diperiksa' : 'Stok aman' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-12 col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">Grafik Penjualan</h6>
                                <div class="text-secondary small">Penjualan selama minggu ini</div>
                            </div>
                            <span class="badge text-bg-success">Minggu Ini</span>
                        </div>
                        @php
                            $labels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                            $dataMinggu = array_fill(0, 7, 0);
                            foreach ($penjualanMingguan as $item) {
                                $hari = \Carbon\Carbon::parse((string) $item->tanggal)->dayOfWeekIso - 1;
                                $dataMinggu[$hari] = (int) $item->total;
                            }
                            $maxPenjualan = max($dataMinggu ?: [1]);
                        @endphp
                        <div class="chart d-flex align-items-end gap-2 border-bottom px-2">
                            @foreach($dataMinggu as $index => $total)
                                <div class="flex-fill d-flex flex-column justify-content-end align-items-center h-100">
                                    <div class="small text-secondary mb-1">
                                        Rp{{ number_format($total / 1000, 0) }}K
                                    </div>
                                    <div class="bar" style="height:{{ $maxPenjualan > 0 ? max(($total / $maxPenjualan) * 170, 5) : 5 }}px" title="Rp{{ number_format($total, 0, ',', '.') }}"></div>
                                    <div class="small text-secondary mt-2">{{ $labels[$index] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="fw-bold mb-1">Produk Terlaris</h6>
                            <div class="text-secondary small">Menu paling banyak terjual</div>
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse($produkTerlaris as $index => $item)
                                <div class="list-group-item px-0 d-flex align-items-center gap-2">
                                    <span class="badge text-bg-success">{{ $index + 1 }}</span>
                                    <div class="product-img rounded bg-success-subtle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-cup-straw text-success"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold small">
                                            {{ $item['nama_menu'] }}
                                        </div>
                                        <div class="text-secondary small">
                                            {{ $item['jumlah_terjual'] }} item terjual
                                        </div>
                                    </div>
                                    <div class="text-success fw-semibold small">
                                        Rp{{ number_format($item['pendapatan'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-secondary py-4">
                                    Belum ada data penjualan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-1">Transaksi Terbaru</h6>
                        <div class="text-secondary small">Daftar transaksi penjualan terakhir</div>
                    </div>
                    <a href="{{ route('admin.transaksi') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small">
                                <th>Kode Transaksi</th>
                                <th>Menu</th>
                                <th>Pembayaran</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $item)
                                @php
                                    $menuTransaksi = collect($item->menu ?? []);
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $item->kode_transaksi }}</td>
                                    <td>
                                        @if($menuTransaksi->isNotEmpty())
                                            {{ $menuTransaksi->pluck('nama_menu')->implode(', ') }}
                                        @else
                                            <span class="text-secondary">Menu tidak tersedia</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->metode_pembayaran }}</td>
                                    <td class="text-success fw-semibold">
                                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($item->status === 'Selesai')
                                            <span class="badge text-bg-success">Selesai</span>
                                        @elseif($item->status === 'Diproses')
                                            <span class="badge text-bg-warning">Diproses</span>
                                        @else
                                            <span class="badge text-bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary small">
                                        {{ $item->tanggal?->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="fw-bold mb-1">Akses Cepat</h6>
                    <div class="text-secondary small">Pilih menu yang ingin digunakan</div>
                </div>
                <div class="row g-2">
                    <div class="col-12 col-md-4">
                        <a href="{{ route('login') }}" class="btn btn-light border w-100 py-3">
                            <i class="bi bi-cart3 fs-4 d-block mb-1 text-success"></i>
                            Mulai Transaksi
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ route('admin.transaksi') }}" class="btn btn-light border w-100 py-3">
                            <i class="bi bi-bar-chart fs-4 d-block mb-1 text-success"></i>
                            Lihat Riwayat
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ route('admin.menu') }}" class="btn btn-light border w-100 py-3">
                            <i class="bi bi-box-seam fs-4 d-block mb-1 text-success"></i>
                            Cek Stok
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>