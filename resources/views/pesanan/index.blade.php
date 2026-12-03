<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Kasir Kelapa Muda</title>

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
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .table-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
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

        .menu-image {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .menu-list {
            max-width: 300px;
        }

        .menu-item {
            padding: 7px 0;
            border-bottom: 1px dashed #dee2e6;
        }

        .menu-item:last-child {
            border-bottom: 0;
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

        .modal-content {
            border-radius: 18px;
        }

        .modal-title {
            font-size: 17px;
        }

        .form-label {
            font-size: 13px;
        }

        .form-select {
            font-size: 13px;
            border-radius: 10px;
            padding: 10px 12px;
        }

        .modal-footer .btn {
            border-radius: 9px;
            font-size: 13px;
        }

        .processed-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .processed-card .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f3f5;
            padding: 16px 18px;
        }

        .processed-card .card-body {
            padding: 18px;
        }

        .processed-menu {
            padding: 8px 0;
            border-bottom: 1px dashed #dee2e6;
        }

        .processed-menu:last-child {
            border-bottom: 0;
        }

        .processed-menu-name {
            font-size: 13px;
            font-weight: 600;
        }

        .processed-menu-detail {
            font-size: 11px;
            color: #6c757d;
        }

        .processed-total {
            border-top: 1px solid #f1f3f5;
            margin-top: 10px;
            padding-top: 12px;
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 82px;
            }

            .table-responsive {
                width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
            }

            .table-responsive .table {
                min-width: 900px;
            }

            .stat-card {
                margin-bottom: 10px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 82px;
                width: calc(100% - 82px);
                max-width: calc(100% - 82px);
                min-height: 100vh;
                padding: 15px !important;
                overflow-x: hidden;
                box-sizing: border-box;
            }

            .header-section {
                width: 100%;
                display: flex !important;
                flex-direction: column;
                align-items: flex-start !important;
                gap: 8px;
                margin-bottom: 1.25rem !important;
            }

            .page-title {
                font-size: 21px;
                line-height: 1.3;
            }

            .page-subtitle {
                font-size: 11px;
                line-height: 1.5;
            }

            .header-section > .text-secondary {
                font-size: 10px !important;
            }

            .row.g-3.mb-4 {
                --bs-gutter-x: 0.75rem;
                --bs-gutter-y: 0.75rem;
            }

            .row.g-3.mb-4 > .col-md-6 {
                width: 100%;
            }

            .stat-card {
                margin-bottom: 0;
                border-radius: 13px;
            }

            .stat-card .card-body {
                padding: 15px !important;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                border-radius: 10px;
                font-size: 17px;
            }

            .stat-card .small {
                font-size: 10px !important;
            }

            .stat-card .fs-4 {
                font-size: 1.15rem !important;
            }

            .table-card {
                border-radius: 13px;
                margin-bottom: 1rem !important;
            }

            .table-card > .card-body {
                padding: 15px !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 {
                gap: 10px;
                align-items: flex-start !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 h5 {
                font-size: 13px !important;
                line-height: 1.4;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 .small {
                font-size: 9px !important;
                line-height: 1.4;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 > .badge {
                flex-shrink: 0;
                font-size: 9px;
                padding: 6px 8px;
            }

            .processed-card {
                border-radius: 13px;
            }

            .processed-card .card-header {
                padding: 13px 14px;
            }

            .processed-card .card-body {
                padding: 14px;
            }

            .processed-card .card-header .small {
                font-size: 9px !important;
            }

            .processed-card .card-header .fw-bold {
                font-size: 11px !important;
                word-break: break-word;
            }

            .processed-card .card-header .badge {
                font-size: 8px;
                padding: 5px 7px;
                white-space: nowrap;
            }

            .processed-card .card-body > .d-flex {
                font-size: 9px;
            }

            .processed-menu {
                padding: 7px 0;
            }

            .processed-menu-name {
                font-size: 11px;
                line-height: 1.4;
                word-break: break-word;
            }

            .processed-menu-detail {
                font-size: 9px;
                line-height: 1.4;
            }

            .processed-menu .text-success {
                font-size: 9px !important;
                white-space: nowrap;
            }

            .processed-total {
                margin-top: 8px;
                padding-top: 10px;
            }

            .processed-total .small {
                font-size: 9px !important;
            }

            .processed-total .fw-bold {
                font-size: 11px !important;
            }

            .processed-total .badge {
                font-size: 8px;
                padding: 5px 7px;
            }

            .processed-card .d-flex.gap-2.mt-3 {
                gap: 6px !important;
            }

            .processed-card .d-flex.gap-2.mt-3 .btn {
                font-size: 9px;
                min-height: 32px;
                padding: 6px 8px;
            }

            .processed-card .d-flex.gap-2.mt-3 .btn i {
                margin-right: 2px !important;
            }

            .search-section {
                display: flex !important;
                flex-direction: column;
                align-items: stretch !important;
                gap: 12px;
                margin-bottom: 1rem !important;
            }

            .search-section h5 {
                font-size: 13px !important;
            }

            .search-section .small {
                font-size: 9px !important;
            }

            .search-box {
                max-width: 100%;
                width: 100%;
            }

            .search-box .form-control {
                font-size: 11px;
                min-height: 36px;
            }

            .search-box .btn {
                min-width: 42px;
            }

            .table-responsive {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
                border-radius: 8px;
            }

            .table-responsive .table {
                min-width: 900px;
                margin-bottom: 0;
            }

            .table thead th {
                font-size: 9px;
                padding: 11px 10px;
            }

            .table tbody td {
                font-size: 10px;
                padding: 11px 10px;
            }

            .menu-list {
                max-width: 280px;
            }

            .menu-item {
                padding: 6px 0;
            }

            .menu-image {
                width: 38px;
                height: 38px;
                margin-right: 10px !important;
            }

            .menu-list .fw-semibold {
                font-size: 10px;
                line-height: 1.4;
            }

            .menu-list .small {
                font-size: 8px !important;
            }

            .menu-list .text-success {
                font-size: 9px !important;
            }

            .table .badge {
                font-size: 8px;
                padding: 5px 7px;
            }

            .btn-action {
                width: 30px;
                height: 30px;
                font-size: 11px;
            }

            .empty-state {
                padding: 40px 15px;
            }

            .empty-state i {
                font-size: 40px;
            }

            .empty-state h6 {
                font-size: 12px;
                margin-top: 12px;
            }

            .empty-state p {
                font-size: 10px;
                line-height: 1.5;
            }

            .table-responsive > .d-flex.justify-content-between.align-items-center.mt-4 {
                min-width: 900px;
                gap: 15px;
            }

            .table-responsive > .d-flex.justify-content-between.align-items-center.mt-4 > div:first-child {
                font-size: 9px !important;
                white-space: nowrap;
            }

            .table-responsive .pagination {
                flex-wrap: nowrap;
                margin-bottom: 0;
            }

            .table-responsive .pagination .page-link {
                font-size: 9px;
                padding: 6px 9px;
            }

            #successAlert {
                top: 10px !important;
                right: 10px !important;
                left: 92px !important;
                margin: 0 !important;
                width: auto;
                max-width: none;
                font-size: 10px;
                padding: 10px 12px;
            }

            .modal-dialog {
                width: calc(100% - 30px);
                max-width: none;
                margin: 15px auto;
            }

            .modal-content {
                border-radius: 14px;
            }

            .modal-header {
                padding: 13px 15px;
            }

            .modal-title {
                font-size: 14px;
            }

            .modal-body {
                padding: 15px;
            }

            .modal-body .small {
                font-size: 10px !important;
            }

            .modal-body .fw-bold,
            .modal-body .fw-semibold {
                font-size: 11px;
            }

            .form-label {
                font-size: 10px;
            }

            .form-select {
                font-size: 11px;
                padding: 9px 10px;
            }

            .modal-body .alert {
                font-size: 9px !important;
                line-height: 1.5;
            }

            .modal-footer {
                padding: 10px 15px;
                gap: 6px;
            }

            .modal-footer .btn {
                font-size: 10px;
                padding: 7px 10px;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                margin-left: 82px;
                width: calc(100% - 82px);
                max-width: calc(100% - 82px);
                padding: 12px !important;
            }

            .page-title {
                font-size: 19px;
            }

            .page-subtitle {
                font-size: 10px;
            }

            .header-section {
                gap: 6px;
                margin-bottom: 1rem !important;
            }

            .header-section > .text-secondary {
                font-size: 9px !important;
            }

            .stat-card .card-body {
                padding: 13px !important;
            }

            .stat-icon {
                width: 37px;
                height: 37px;
                font-size: 15px;
            }

            .stat-card .small {
                font-size: 9px !important;
            }

            .stat-card .fs-4 {
                font-size: 1.05rem !important;
            }

            .table-card > .card-body {
                padding: 12px !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 h5 {
                font-size: 12px !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 .small {
                font-size: 8px !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 > .badge {
                font-size: 8px;
                padding: 5px 7px;
            }

            .processed-card .card-header {
                padding: 12px;
            }

            .processed-card .card-body {
                padding: 12px;
            }

            .processed-card .card-header .fw-bold {
                font-size: 10px !important;
            }

            .processed-card .card-header .badge {
                font-size: 7px;
            }

            .processed-card .d-flex.gap-2.mt-3 .btn {
                font-size: 8px;
                min-height: 30px;
            }

            .search-section {
                gap: 10px;
            }

            .search-section h5 {
                font-size: 12px !important;
            }

            .search-section .small {
                font-size: 8px !important;
            }

            .search-box .form-control {
                font-size: 10px;
                min-height: 34px;
            }

            .search-box .btn {
                min-width: 38px;
            }

            .table-responsive {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
            }

            .table-responsive .table {
                min-width: 900px;
                margin-bottom: 0;
            }

            .table thead th {
                font-size: 8px;
                padding: 10px 9px;
            }

            .table tbody td {
                font-size: 9px;
                padding: 10px 9px;
            }

            .menu-list {
                max-width: 260px;
            }

            .menu-image {
                width: 35px;
                height: 35px;
                margin-right: 8px !important;
            }

            .menu-list .fw-semibold {
                font-size: 9px;
            }

            .menu-list .small {
                font-size: 7px !important;
            }

            .menu-list .text-success {
                font-size: 8px !important;
            }

            .table .badge {
                font-size: 7px;
                padding: 4px 6px;
            }

            .btn-action {
                width: 28px;
                height: 28px;
                font-size: 10px;
            }

            #successAlert {
                left: 92px !important;
                right: 8px !important;
                top: 8px !important;
                font-size: 9px;
                padding: 9px 10px;
            }

            .modal-dialog {
                width: calc(100% - 20px);
                margin: 10px auto;
            }

            .modal-header {
                padding: 11px 12px;
            }

            .modal-body {
                padding: 12px;
            }

            .modal-footer {
                padding: 9px 12px;
            }
        }

        @media (max-width: 400px) {
            .main-content {
                margin-left: 82px;
                width: calc(100% - 82px);
                max-width: calc(100% - 82px);
                padding: 10px !important;
            }

            .page-title {
                font-size: 17px;
            }

            .page-subtitle {
                font-size: 9px;
            }

            .header-section > .text-secondary {
                font-size: 8px !important;
            }

            .stat-card .card-body {
                padding: 11px !important;
            }

            .stat-icon {
                width: 34px;
                height: 34px;
                font-size: 14px;
                margin-right: 10px !important;
            }

            .stat-card .small {
                font-size: 8px !important;
            }

            .stat-card .fs-4 {
                font-size: 0.95rem !important;
            }

            .table-card > .card-body {
                padding: 10px !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 h5 {
                font-size: 11px !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 .small {
                font-size: 7px !important;
            }

            .table-card .card-body > .d-flex.justify-content-between.align-items-center.mb-4 > .badge {
                font-size: 7px;
                padding: 4px 6px;
            }

            .processed-card .card-header {
                padding: 10px;
            }

            .processed-card .card-body {
                padding: 10px;
            }

            .processed-menu-name {
                font-size: 10px;
            }

            .processed-menu-detail {
                font-size: 8px;
            }

            .processed-menu .text-success {
                font-size: 8px !important;
            }

            .processed-total .small {
                font-size: 8px !important;
            }

            .processed-total .fw-bold {
                font-size: 10px !important;
            }

            .processed-total .badge {
                font-size: 7px;
                padding: 4px 6px;
            }

            .processed-card .d-flex.gap-2.mt-3 .btn {
                font-size: 7px;
                min-height: 29px;
                padding: 5px 6px;
            }

            .search-section h5 {
                font-size: 11px !important;
            }

            .search-section .small {
                font-size: 7px !important;
            }

            .search-box .form-control {
                font-size: 9px;
                min-height: 32px;
            }

            .search-box .btn {
                min-width: 36px;
            }

            .table-responsive .table {
                min-width: 820px;
            }

            .table thead th {
                font-size: 7px;
                padding: 9px 8px;
            }

            .table tbody td {
                font-size: 8px;
                padding: 9px 8px;
            }

            .menu-image {
                width: 32px;
                height: 32px;
            }

            .menu-list .fw-semibold {
                font-size: 8px;
            }

            .menu-list .small {
                font-size: 6px !important;
            }

            .menu-list .text-success {
                font-size: 7px !important;
            }

            .btn-action {
                width: 26px;
                height: 26px;
                font-size: 9px;
            }

            #successAlert {
                left: 90px !important;
                right: 6px !important;
                top: 6px !important;
                font-size: 8px;
                padding: 8px;
            }

            .modal-dialog {
                width: calc(100% - 16px);
                margin: 8px auto;
            }

            .modal-title {
                font-size: 12px;
            }

            .modal-body {
                padding: 10px;
            }

            .modal-footer .btn {
                font-size: 9px;
                padding: 6px 8px;
            }
        }
    </style>
</head>

<body>
    @include('layouts.sidebar_kasir')

    <main class="main-content p-4">

        @if(session('success'))
            <div id="successAlert"
                 class="position-fixed top-0 end-0 m-4 alert alert-success shadow-sm border-0 d-flex align-items-center"
                 style="z-index: 9999;">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="header-section d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-1">Pesanan</h1>
                <div class="page-subtitle">
                    Kelola pesanan pelanggan yang sedang diproses
                </div>
            </div>

            <div class="text-secondary small">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <div>
                            <div class="small text-secondary mb-1">
                                Pesanan Diproses
                            </div>

                            <div class="fs-4 fw-bold">
                                {{ $transaksi->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                            <i class="bi bi-cash-stack"></i>
                        </div>

                        <div>
                            <div class="small text-secondary mb-1">
                                Total Nilai Pesanan
                            </div>

                            <div class="fs-4 fw-bold">
                                Rp{{ number_format($transaksi->sum('total_harga'), 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="card table-card mb-4">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-hourglass-split text-primary me-2"></i>
                            Pesanan Sedang Diproses
                        </h5>

                        <div class="small text-secondary">
                            Pesanan yang perlu segera diselesaikan
                        </div>
                    </div>

                    <span class="badge rounded-pill text-bg-primary">
                        {{ $transaksi->count() }} Pesanan
                    </span>

                </div>

                <div class="row g-3">

                    @forelse($transaksi as $item)

                        <div class="col-md-6 col-xl-4">

                            <div class="card processed-card">

                                <div class="card-header">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <div class="small text-secondary mb-1">
                                                No. Pesanan
                                            </div>

                                            <div class="fw-bold text-primary">
                                                #{{ $item->kode_transaksi }}
                                            </div>
                                        </div>

                                        <span class="badge rounded-pill text-bg-primary">
                                            <i class="bi bi-arrow-repeat me-1"></i>
                                            Diproses
                                        </span>

                                    </div>

                                </div>

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                        <div class="small text-secondary">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $item->tanggal->format('H:i') }}
                                        </div>

                                        <div class="small text-secondary">
                                            {{ $item->tanggal->format('d/m/Y') }}
                                        </div>

                                    </div>

                                    <div class="mb-3">

                                        @if(!empty($item->menu) && is_array($item->menu))

                                            @foreach($item->menu as $menu)

                                                <div class="processed-menu">

                                                    <div class="d-flex justify-content-between align-items-center">

                                                        <div>
                                                            <div class="processed-menu-name">
                                                                {{ $menu['nama_menu'] ?? 'Menu tidak tersedia' }}
                                                            </div>

                                                            <div class="processed-menu-detail">
                                                                {{ $menu['jumlah'] ?? 0 }} ×
                                                                Rp{{ number_format($menu['harga'] ?? 0, 0, ',', '.') }}
                                                            </div>
                                                        </div>

                                                        <div class="fw-semibold text-success small">
                                                            Rp{{ number_format($menu['subtotal'] ?? 0, 0, ',', '.') }}
                                                        </div>

                                                    </div>

                                                </div>

                                            @endforeach

                                        @else

                                            <div class="small text-secondary">
                                                Menu tidak tersedia
                                            </div>

                                        @endif

                                    </div>

                                    <div class="processed-total">

                                        <div class="d-flex justify-content-between align-items-center mb-2">

                                            <span class="small text-secondary">
                                                Total
                                            </span>

                                            <span class="fw-bold text-success">
                                                Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                            </span>

                                        </div>

                                        <div class="d-flex justify-content-between align-items-center">

                                            <span class="small text-secondary">
                                                Pembayaran
                                            </span>

                                            @if($item->metode_pembayaran === 'Cash')

                                                <span class="badge rounded-pill text-bg-success">
                                                    <i class="bi bi-cash me-1"></i>
                                                    Cash
                                                </span>

                                            @else

                                                <span class="badge rounded-pill text-bg-info">
                                                    <i class="bi bi-qr-code me-1"></i>
                                                    QRIS
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="d-flex gap-2 mt-3">

                                        <a href="{{ route('pesanan.edit', $item->id) }}"
                                           class="btn btn-outline-primary btn-sm flex-fill">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Ubah Pesanan
                                        </a>

                                        <button type="button"
                                                class="btn btn-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#statusModal{{ $item->id }}"
                                                title="Ubah Status">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="empty-state py-5">

                                <i class="bi bi-check-circle"></i>

                                <h6>
                                    Tidak Ada Pesanan Diproses
                                </h6>

                                <p class="mb-0">
                                    Semua pesanan sudah selesai atau belum ada pesanan baru.
                                </p>

                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        <div class="card table-card">

            <div class="card-body p-4">

                <div class="search-section d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Daftar Pesanan
                        </h5>

                        <div class="small text-secondary">
                            Daftar pesanan yang sedang diproses
                        </div>
                    </div>

                    <form action="{{ route('kasir.pesanan') }}"
                          method="GET"
                          class="search-box">

                        <div class="input-group">

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Cari pesanan..."
                                   value="{{ request('search') }}">

                            <button type="submit"
                                    class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>

                        </div>

                    </form>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead>
                            <tr>
                                <th class="text-center">NO. PESANAN</th>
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

                                                        <div class="d-flex align-items-center">

                                                            <div class="menu-image me-3 bg-success-subtle d-flex align-items-center justify-content-center">
                                                                <i class="bi bi-cup-straw text-success"></i>
                                                            </div>

                                                            <div class="flex-grow-1">

                                                                <div class="fw-semibold">
                                                                    {{ $menu['nama_menu'] ?? 'Menu tidak tersedia' }}
                                                                </div>

                                                                <div class="small text-secondary">
                                                                    Rp{{ number_format($menu['harga'] ?? 0, 0, ',', '.') }}
                                                                    ×
                                                                    {{ $menu['jumlah'] ?? 0 }}
                                                                </div>

                                                            </div>

                                                            <div class="text-end">

                                                                <div class="fw-semibold text-success">
                                                                    Rp{{ number_format($menu['subtotal'] ?? 0, 0, ',', '.') }}
                                                                </div>

                                                            </div>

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

                                        @else

                                            <span class="badge rounded-pill text-bg-info">
                                                <i class="bi bi-qr-code me-1"></i>
                                                QRIS
                                            </span>

                                        @endif

                                    </td>

                                    <td class="text-center">

                                        <div class="fw-semibold">
                                            {{ $item->tanggal->format('H:i') }}
                                        </div>

                                        <div class="small text-secondary">
                                            {{ $item->tanggal->format('d/m/Y') }}
                                        </div>

                                    </td>

                                    <td class="text-center">

                                        @if($item->status === 'Diproses')

                                            <span class="badge rounded-pill text-bg-primary">
                                                <i class="bi bi-arrow-repeat me-1"></i>
                                                Diproses
                                            </span>

                                        @elseif($item->status === 'Selesai')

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

                                        <div class="d-flex justify-content-center gap-1">

                                            <a href="{{ route('pesanan.edit', $item->id) }}"
                                               class="btn btn-sm btn-outline-primary btn-action"
                                               title="Ubah Pesanan">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <button type="button"
                                                    class="btn btn-sm btn-outline-warning btn-action"
                                                    title="Ubah Status"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#statusModal{{ $item->id }}">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7">

                                        <div class="empty-state">

                                            <i class="bi bi-receipt"></i>

                                            <h6>
                                                Belum Ada Pesanan
                                            </h6>

                                            <p class="mb-0">
                                                Belum terdapat pesanan yang sedang diproses.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                    @if($transaksi->hasPages())

                        <div class="d-flex justify-content-between align-items-center mt-4">

                            <div class="small text-secondary">
                                Menampilkan {{ $transaksi->firstItem() }} - {{ $transaksi->lastItem() }}
                                dari {{ $transaksi->total() }} pesanan
                            </div>

                            <div>
                                {{ $transaksi->links() }}
                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </main>

    @foreach($transaksi as $item)

        <div class="modal fade"
             id="statusModal{{ $item->id }}"
             tabindex="-1"
             aria-labelledby="statusModalLabel{{ $item->id }}"
             aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content border-0 shadow">

                    <div class="modal-header">

                        <h5 class="modal-title fw-bold"
                            id="statusModalLabel{{ $item->id }}">
                            Ubah Status Pesanan
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                        </button>

                    </div>

                    <form action="{{ route('pesanan.updateStatus', $item->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="modal-body">

                            <div class="mb-3">

                                <div class="small text-secondary mb-1">
                                    No. Pesanan
                                </div>

                                <div class="fw-bold text-primary">
                                    #{{ $item->kode_transaksi }}
                                </div>

                            </div>

                            <div class="mb-3">

                                <div class="small text-secondary mb-2">
                                    Menu Pesanan
                                </div>

                                @if(!empty($item->menu) && is_array($item->menu))

                                    @foreach($item->menu as $menu)

                                        <div class="d-flex justify-content-between border-bottom py-2">

                                            <div>

                                                <div class="fw-semibold">
                                                    {{ $menu['nama_menu'] ?? 'Menu tidak tersedia' }}
                                                </div>

                                                <div class="small text-secondary">
                                                    {{ $menu['jumlah'] ?? 0 }}
                                                    ×
                                                    Rp{{ number_format($menu['harga'] ?? 0, 0, ',', '.') }}
                                                </div>

                                            </div>

                                            <div class="fw-semibold">
                                                Rp{{ number_format($menu['subtotal'] ?? 0, 0, ',', '.') }}
                                            </div>

                                        </div>

                                    @endforeach

                                @endif

                            </div>

                            <div class="d-flex justify-content-between mb-3">

                                <span class="fw-semibold">
                                    Total
                                </span>

                                <span class="fw-bold text-success">
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </span>

                            </div>

                            <div class="mb-3">

                                <label for="status{{ $item->id }}"
                                       class="form-label fw-semibold">
                                    Status Pesanan
                                </label>

                                <select name="status"
                                        id="status{{ $item->id }}"
                                        class="form-select"
                                        required>

                                    <option value="Diproses"
                                        {{ $item->status === 'Diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="Selesai"
                                        {{ $item->status === 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>

                                    <option value="Dibatalkan"
                                        {{ $item->status === 'Dibatalkan' ? 'selected' : '' }}>
                                        Dibatalkan
                                    </option>

                                </select>

                            </div>

                            <div class="alert alert-warning small mb-0">

                                <i class="bi bi-info-circle me-1"></i>

                                Pastikan status pesanan sudah sesuai sebelum disimpan.

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit"
                                    class="btn btn-success">
                                <i class="bi bi-check-lg me-1"></i>
                                Simpan Status
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    @endforeach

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