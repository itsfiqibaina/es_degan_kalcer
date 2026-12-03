<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - Kelapa Muda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @media print {
            .sidebar, .btn-cetak, .btn-kembali {
                display: none !important;
            }
            .main-content {
                margin: 0 !important;
                width: 100% !important;
            }
            body {
                background: #fff !important;
            }
        }
    </style>
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <main class="main-content flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('kasir.riwayat') }}" class="btn btn-sm btn-outline-secondary btn-kembali mb-3">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat
                </a>
                <h3 class="fw-bold mb-1">Detail Transaksi</h3>
                <p class="text-secondary mb-0">Informasi lengkap transaksi penjualan</p>
            </div>
            <button type="button" class="btn btn-success btn-cetak" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Cetak Struk
            </button>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-success mb-1">
                            {{ $transaksi->kode_transaksi }}
                        </h5>
                        <small class="text-secondary">
                            {{ $transaksi->tanggal?->format('d F Y • H:i') }} WIB
                        </small>
                    </div>

                    @if($transaksi->status === 'Selesai')
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i>Selesai
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                            <i class="bi bi-x-circle me-1"></i>Dibatalkan
                        </span>
                    @endif
                </div>
            </div>
        </div>

        @php
            $items = is_array($transaksi->menu) ? $transaksi->menu : [];
            $subtotal = collect($items)->sum('subtotal');
            $selisih = $subtotal - $transaksi->total_harga;
            $diskon = $selisih > 0 ? $selisih : 0;
        @endphp

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Detail Produk</h5>
                            <span class="text-secondary small">
                                {{ count($items) }} Item
                            </span>
                        </div>

                        @forelse($items as $item)
                            <div class="d-flex align-items-center py-3 border-bottom">
                                <div class="bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:50px;height:50px;">
                                    <i class="bi bi-cup-straw fs-4"></i>
                                </div>

                                <div class="ms-3 flex-grow-1">
                                    <div class="fw-semibold">
                                        {{ $item['nama_menu'] ?? 'Menu tidak tersedia' }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $item['jumlah'] ?? 0 }} ×
                                        Rp{{ number_format($item['harga'] ?? 0, 0, ',', '.') }}
                                    </small>
                                </div>

                                <div class="text-end">
                                    <div class="fw-bold">
                                        Rp{{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-secondary">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Data menu tidak tersedia.
                            </div>
                        @endforelse

                        <div class="pt-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Subtotal</span>
                                <strong>
                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                </strong>
                            </div>

                            @if($diskon > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary">Diskon</span>
                                    <strong class="text-danger">
                                        - Rp{{ number_format($diskon, 0, ',', '.') }}
                                    </strong>
                                </div>
                            @endif

                            <div class="border-top pt-3 mt-3 d-flex justify-content-between">
                                <span class="fw-bold">Total Pembayaran</span>
                                <strong class="text-success fs-5">
                                    Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Informasi Pembayaran</h5>

                        <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-4">
                            <div class="bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:45px;height:45px;">
                                <i class="bi {{ $transaksi->metode_pembayaran === 'QRIS' ? 'bi-qr-code' : 'bi-cash' }} fs-5"></i>
                            </div>

                            <div class="ms-3">
                                <div class="fw-semibold">
                                    {{ $transaksi->metode_pembayaran }}
                                </div>
                                <small class="text-success">
                                    Pembayaran berhasil
                                </small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">
                                <i class="bi bi-wallet2 me-2"></i>Metode
                            </span>
                            <strong>{{ $transaksi->metode_pembayaran }}</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">
                                <i class="bi bi-cash-stack me-2"></i>Total
                            </span>
                            <strong class="text-success">
                                Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Informasi Transaksi</h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">
                                <i class="bi bi-hash me-2"></i>ID Transaksi
                            </span>
                            <strong>#{{ $transaksi->id }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">
                                <i class="bi bi-receipt me-2"></i>Kode
                            </span>
                            <strong>{{ $transaksi->kode_transaksi }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">
                                <i class="bi bi-calendar3 me-2"></i>Tanggal
                            </span>
                            <strong>
                                {{ $transaksi->tanggal?->format('d M Y') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">
                                <i class="bi bi-clock me-2"></i>Waktu
                            </span>
                            <strong>
                                {{ $transaksi->tanggal?->format('H:i') }} WIB
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">
                                <i class="bi bi-check-circle me-2"></i>Status
                            </span>

                            @if($transaksi->status === 'Selesai')
                                <strong class="text-success">Selesai</strong>
                            @else
                                <strong class="text-danger">Dibatalkan</strong>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>