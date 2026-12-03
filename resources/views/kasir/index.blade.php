<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Kelapa Muda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }
        .object-fit-cover {
            object-fit: cover;
        }
        .app-container {
            width: 100%;
            height: 100vh;
            max-width: none;
            overflow: hidden;
            display: flex;
        }
        .main-content {
            margin-left: 82px;
            min-width: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .product-content {
            min-width: 0;
        }
        .order-panel {
            width: 325px;
            min-width: 325px;
            height: 100vh;
            overflow: hidden;
            flex-shrink: 0;
        }
        .order-panel #cartContainer {
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .order-panel > .border-top {
            flex-shrink: 0;
        }
        .order-panel > .mt-3 {
            flex-shrink: 0;
        }
        @media (max-width: 992px) and (min-width: 769px) {
            .order-panel {
                width: 280px;
                min-width: 280px;
            }
        }
        @media (max-width: 768px) {
            html,
            body {
                width: 100%;
                height: 100%;
                overflow: hidden;
            }
            .app-container {
                width: 100%;
                height: 100vh;
                max-width: none;
                overflow: hidden;
                display: block;
                position: relative;
            }
            .main-content {
                width: calc(100% - 82px);
                max-width: calc(100% - 82px);
                min-width: 0;
                height: 100vh;
                margin-left: 82px;
                padding: 1rem !important;
                overflow-x: hidden;
                overflow-y: auto;
                box-sizing: border-box;
                padding-bottom: 1rem !important;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 {
                width: 100%;
                min-width: 0;
                display: flex !important;
                flex-wrap: wrap;
                align-items: flex-start !important;
                gap: 0.75rem;
                margin-bottom: 1rem !important;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 > div:first-child {
                min-width: 0;
                max-width: 100%;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 .fs-4 {
                font-size: 1rem !important;
                line-height: 1.35;
                word-break: normal;
                overflow-wrap: break-word;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 .small {
                font-size: 9px !important;
                line-height: 1.3;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 .input-group {
                width: 100% !important;
                max-width: none !important;
                flex: 0 0 100%;
                min-width: 0;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 .input-group-text {
                padding-left: 0.6rem;
                padding-right: 0.6rem;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 #searchInput {
                min-width: 0;
                font-size: 12px;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-3 {
                width: 100%;
                min-width: 0;
                margin-bottom: 0.75rem !important;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-3 h2 {
                font-size: 0.95rem !important;
                line-height: 1.3;
                word-break: normal;
                overflow-wrap: break-word;
            }
            .main-content > .d-flex.flex-wrap.gap-2.mb-4 {
                width: 100%;
                margin-bottom: 1rem !important;
                overflow-x: auto;
                overflow-y: hidden;
                flex-wrap: nowrap !important;
                scrollbar-width: none;
            }
            .main-content > .d-flex.flex-wrap.gap-2.mb-4::-webkit-scrollbar {
                display: none;
            }
            .main-content > .d-flex.flex-wrap.gap-2.mb-4 .category {
                flex-shrink: 0;
                white-space: nowrap;
            }
            #productContainer {
                width: 100%;
                max-width: 100%;
                margin-left: 0;
                margin-right: 0;
                --bs-gutter-x: 0.75rem;
                --bs-gutter-y: 0.75rem;
            }
            #productContainer > .col {
                width: 50%;
                max-width: 50%;
                padding-left: 0.375rem;
                padding-right: 0.375rem;
            }
            #productContainer .position-relative.p-2 {
                padding: 0.4rem !important;
            }
            #productContainer .position-relative.p-2 > div {
                height: 100px !important;
            }
            #productContainer .favorite {
                width: 28px;
                height: 28px;
                margin: 0.5rem !important;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 14px;
            }
            #productContainer .card-body {
                padding: 0.5rem !important;
            }
            #productContainer .card-body .fw-bold.small {
                font-size: 11px !important;
                line-height: 1.35;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            #productContainer .card-body .text-secondary {
                font-size: 9px !important;
                line-height: 1.3;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            #productContainer .card-body .text-success {
                font-size: 10px !important;
            }
            #productContainer .card-body .text-secondary.mt-1 {
                font-size: 9px !important;
            }
            #productContainer .card-body .btn-success {
                font-size: 9px;
                padding: 0.3rem 0.55rem;
                white-space: nowrap;
            }
            .order-panel {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                left: 82px;
                width: auto;
                min-width: 0;
                height: 100vh;
                max-height: none;
                z-index: 1060;
                background-color: #ffffff;
                border-left: 1px solid #dee2e6 !important;
                border-top: 0;
                border-radius: 14px 0 0 14px;
                padding: 0.75rem !important;
                overflow: hidden;
                box-sizing: border-box;
                box-shadow: -4px 0 15px rgba(0, 0, 0, 0.08);
                transform: translateX(100%);
                transition: transform 0.25s ease;
            }
            .order-panel.mobile-cart-open {
                transform: translateX(0);
            }
            #mobileCartButton {
                position: fixed;
                right: 18px;
                bottom: 18px;
                width: 52px;
                height: 52px;
                border-radius: 50%;
                z-index: 1055;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 21px;
                padding: 0;
            }
            #mobileCartBadge {
                position: absolute;
                top: -4px;
                right: -4px;
                min-width: 21px;
                height: 21px;
                padding: 0 5px;
                display: flex;
                justify-content: center;
                align-items: center;
                background-color: #dc3545;
                color: #ffffff;
                border-radius: 50%;
                font-size: 10px;
                font-weight: 600;
                border: 2px solid #ffffff;
            }
            .order-panel > .d-flex.justify-content-between.align-items-center.mb-3 {
                margin-bottom: 0.5rem !important;
                min-height: 24px;
            }
            .order-panel h2 {
                font-size: 0.9rem !important;
            }
            .order-panel .btn-link {
                font-size: 10px;
            }
            .order-panel #cartContainer {
                width: 100%;
                max-height: 17vh;
                min-height: 40px;
                overflow-x: hidden;
                overflow-y: auto;
                flex: 0 1 auto !important;
                margin-bottom: 0.5rem;
            }
            .order-panel #cartContainer .text-center {
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
                font-size: 11px;
            }
            .order-panel #cartContainer .fs-1 {
                font-size: 1.75rem !important;
                margin-bottom: 0.5rem !important;
            }
            .order-panel #cartContainer .d-flex.gap-2.py-2 {
                padding-top: 0.4rem !important;
                padding-bottom: 0.4rem !important;
            }
            .order-panel #cartContainer .rounded-2.flex-shrink-0 {
                width: 50px !important;
                height: 50px !important;
            }
            .order-panel #cartContainer .fw-bold {
                font-size: 11px !important;
            }
            .order-panel #cartContainer .text-success {
                font-size: 10px !important;
            }
            .order-panel #cartContainer button {
                width: 20px !important;
                height: 20px !important;
                font-size: 10px;
            }
            .order-panel > .border-top {
                padding-top: 0.5rem !important;
            }
            .order-panel > .border-top .d-flex {
                margin-bottom: 0.2rem !important;
                font-size: 10px !important;
            }
            .order-panel > .border-top .fw-bold {
                font-size: 12px !important;
            }
            .order-panel > .mt-3 {
                margin-top: 0.5rem !important;
            }
            .order-panel > .mt-3 h3 {
                font-size: 11px !important;
                margin-bottom: 0.35rem !important;
            }
            .order-panel .payment-method {
                min-height: 34px;
                font-size: 11px;
                padding: 0.3rem 0.5rem;
            }
            .order-panel #cashInput {
                margin-top: 0.4rem !important;
            }
            .order-panel #cashInput button {
                min-height: 34px;
                font-size: 10px;
                padding: 0.3rem 0.5rem;
            }
            .order-panel #changeContainer {
                margin-top: 0.4rem !important;
                padding: 0.4rem !important;
                font-size: 10px !important;
            }
            .order-panel .btn-success.w-100 {
                min-height: 35px;
                font-size: 11px;
                padding-top: 0.4rem;
                padding-bottom: 0.4rem;
            }
            #paymentModal .modal-dialog {
                width: calc(100% - 1.5rem);
                max-width: none;
                margin-left: 0.75rem;
                margin-right: 0.75rem;
            }
            #paymentModal .modal-content {
                width: 100%;
            }
            #paymentModal .modal-header {
                padding: 0.85rem 1rem;
            }
            #paymentModal .modal-body {
                padding: 1rem;
            }
            #paymentModal .modal-title {
                font-size: 1rem;
            }
            #paymentModal .payment-option {
                font-size: 10px;
                min-height: 38px;
                padding-left: 0.2rem;
                padding-right: 0.2rem;
            }
            #qrisModal .modal-dialog {
                width: calc(100% - 1rem);
                max-width: none;
                margin-left: 0.5rem;
                margin-right: 0.5rem;
            }
            #qrisModal .modal-content {
                max-height: calc(100vh - 1rem);
                overflow-y: auto;
            }
            #qrisModal .modal-header {
                padding: 0.85rem 1rem;
            }
            #qrisModal .modal-body {
                padding: 1rem;
            }
            #qrisModal .modal-title {
                font-size: 1rem;
            }
            #qrisContainer {
                width: 230px !important;
                height: 230px !important;
                max-width: 70vw;
                max-height: 70vw;
            }
            #qrisImage {
                width: 200px !important;
                height: 200px !important;
                max-width: 60vw;
                max-height: 60vw;
            }
            #qrisAmount {
                font-size: 1.4rem !important;
            }
            #qrisMessage {
                font-size: 10px !important;
            }
            #qrisModal .alert {
                font-size: 10px !important;
                padding: 0.65rem;
            }
            #qrisModal .btn {
                font-size: 11px;
            }
        }
        @media (max-width: 576px) {
            .main-content {
                padding: 0.75rem !important;
                padding-bottom: 0.75rem !important;
            }
            #productContainer > .col {
                width: 50%;
                max-width: 50%;
            }
            #productContainer .position-relative.p-2 > div {
                height: 90px !important;
            }
            .order-panel {
                padding: 0.65rem !important;
            }
            .order-panel #cartContainer {
                max-height: 18vh;
            }
            .order-panel > .border-top .d-flex {
                font-size: 9px !important;
            }
            .order-panel > .border-top .fw-bold {
                font-size: 11px !important;
            }
            .order-panel > .mt-3 h3 {
                font-size: 10px !important;
            }
            .order-panel .payment-method {
                min-height: 32px;
                font-size: 10px;
            }
            .order-panel #cashInput button {
                min-height: 32px;
                font-size: 9px;
            }
            .order-panel #changeContainer {
                font-size: 9px !important;
            }
            .order-panel .btn-success.w-100 {
                min-height: 34px;
                font-size: 10px;
            }
        }
        @media (max-width: 400px) {
            .main-content {
                width: calc(100% - 82px);
                max-width: calc(100% - 82px);
                padding: 0.6rem !important;
                padding-bottom: 0.6rem !important;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 {
                gap: 0.5rem;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 .fs-4 {
                font-size: 0.9rem !important;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-4 .small {
                font-size: 8px !important;
            }
            .main-content > .d-flex.justify-content-between.align-items-center.mb-3 h2 {
                font-size: 0.85rem !important;
            }
            #productContainer {
                --bs-gutter-x: 0.5rem;
                --bs-gutter-y: 0.5rem;
            }
            #productContainer > .col {
                width: 50%;
                max-width: 50%;
                padding-left: 0.25rem;
                padding-right: 0.25rem;
            }
            #productContainer .position-relative.p-2 > div {
                height: 75px !important;
            }
            #productContainer .card-body {
                padding: 0.4rem !important;
            }
            #productContainer .card-body .fw-bold.small {
                font-size: 9px !important;
            }
            #productContainer .card-body .text-secondary {
                font-size: 8px !important;
            }
            #productContainer .card-body .text-success {
                font-size: 9px !important;
            }
            #productContainer .card-body .text-secondary.mt-1 {
                font-size: 8px !important;
            }
            #productContainer .card-body .btn-success {
                font-size: 8px;
                padding: 0.25rem 0.4rem;
            }
            #productContainer .favorite {
                width: 24px;
                height: 24px;
                margin: 0.35rem !important;
                font-size: 12px;
            }
            .order-panel {
                left: 82px;
                right: 0;
                padding: 0.55rem !important;
                border-radius: 12px 0 0 12px;
            }
            .order-panel > .d-flex.justify-content-between.align-items-center.mb-3 {
                margin-bottom: 0.35rem !important;
            }
            .order-panel h2 {
                font-size: 0.8rem !important;
            }
            .order-panel .btn-link {
                font-size: 9px;
            }
            .order-panel #cartContainer {
                max-height: 17vh;
            }
            .order-panel #cartContainer .rounded-2.flex-shrink-0 {
                width: 42px !important;
                height: 42px !important;
            }
            .order-panel #cartContainer .fw-bold {
                font-size: 9px !important;
            }
            .order-panel #cartContainer .text-success {
                font-size: 9px !important;
            }
            .order-panel .payment-method {
                min-height: 30px;
                font-size: 9px;
                padding: 0.25rem;
            }
            .order-panel #cashInput button {
                min-height: 30px;
                font-size: 8px;
            }
            .order-panel #changeContainer {
                font-size: 8px !important;
                padding: 0.35rem !important;
            }
            .order-panel .btn-success.w-100 {
                min-height: 32px;
                font-size: 9px;
                padding: 0.3rem;
            }
            #qrisContainer {
                width: 200px !important;
                height: 200px !important;
            }
            #qrisImage {
                width: 175px !important;
                height: 175px !important;
            }
            #qrisAmount {
                font-size: 1.2rem !important;
            }
        }
        @media (max-width: 768px) and (orientation: landscape) {
            .main-content {
                padding-bottom: 0.75rem !important;
            }
            .order-panel {
                max-height: none;
            }
            .order-panel #cartContainer {
                max-height: 18vh;
            }
            #productContainer .position-relative.p-2 > div {
                height: 85px !important;
            }
        }
        @media (max-width: 768px) {
            *,
            *::before,
            *::after {
                box-sizing: border-box;
            }
            img,
            svg,
            video,
            canvas {
                max-width: 100%;
            }
            button,
            input,
            textarea,
            select {
                max-width: 100%;
            }
        }
    </style>
</head>
<body class="bg-success-subtle text-dark">
<div class="app-container bg-white overflow-hidden d-flex">
    @include('layouts.sidebar_kasir')
    <main class="main-content flex-grow-1 p-4 bg-body-tertiary">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="small text-secondary mb-1">
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </div>
                <div class="fs-4 fw-bold">
                    Es Degan Kalcer
                </div>
            </div>
            <div class="input-group" style="max-width: 280px;">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input
                    type="text"
                    id="searchInput"
                    class="form-control"
                    placeholder="Cari menu..."
                    oninput="searchProduct()"
                >
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fs-5 fw-bold mb-0">
                Pilih Menu Kelapa Muda
            </h2>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-4">
            <button
                type="button"
                class="btn btn-success btn-sm px-3 active category"
                onclick="filterCategory('Semua', this)"
            >
                Semua
            </button>
        </div>
        <div
            class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3"
            id="productContainer"
        ></div>
    </main>
    <aside class="order-panel bg-white border-start p-3 d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fs-6 fw-bold mb-0">
                Pesanan Saya
            </h2>
            <div class="d-flex align-items-center gap-2">
                <button
                    type="button"
                    class="btn btn-link btn-sm text-secondary text-decoration-none p-0"
                    onclick="resetCart()"
                >
                    Hapus Semua
                </button>
                <button
                    type="button"
                    class="btn btn-light btn-sm d-md-none"
                    onclick="toggleMobileCart()"
                    aria-label="Tutup keranjang"
                >
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
        <div
            class="flex-grow-1 overflow-auto"
            id="cartContainer"
        ></div>
        <div class="border-top pt-3">
            <div class="d-flex justify-content-between mb-2 small">
                <span>Items</span>
                <span id="itemsTotal">Rp0</span>
            </div>
            <div class="d-flex justify-content-between mb-2 small text-danger">
                <span>Diskon</span>
                <span id="discount">-Rp0</span>
            </div>
            <div class="d-flex justify-content-between fw-bold fs-6">
                <span>Total</span>
                <span id="grandTotal">Rp0</span>
            </div>
        </div>
        <div class="mt-3">
            <h3 class="fs-6 fw-semibold mb-2">
                Pembayaran
            </h3>
            <div class="d-flex gap-2">
                <button
                    type="button"
                    class="btn btn-dark btn-sm flex-fill payment-method active"
                    onclick="selectPayment(this, 'Cash')"
                >
                    Cash
                </button>
                <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm flex-fill payment-method"
                    onclick="selectPayment(this, 'QRIS')"
                >
                    QRIS
                </button>
            </div>
            <div id="cashInput" class="mt-2">
                <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm w-100 text-start d-flex justify-content-between align-items-center"
                    data-bs-toggle="modal"
                    data-bs-target="#paymentModal"
                >
                    <span
                        id="paymentPlaceholder"
                        class="text-secondary"
                    >
                        Pilih nominal pembayaran
                    </span>
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <input
                type="hidden"
                id="payment"
                value=""
            >
            <div
                id="changeContainer"
                class="d-flex justify-content-between bg-success-subtle rounded p-2 mt-2 small"
            >
                <span>Kembalian</span>
                <span id="change">Rp0</span>
            </div>
            <button
                type="button"
                class="btn btn-success w-100 mt-2"
                onclick="checkout()"
            >
                Buat Pesanan
            </button>
        </div>
    </aside>
    <button
        type="button"
        id="mobileCartButton"
        class="btn btn-success shadow d-md-none"
        onclick="toggleMobileCart()"
        aria-label="Buka Pesanan Saya"
    >
        <i class="bi bi-cart3"></i>
        <span id="mobileCartBadge">0</span>
    </button>
</div>
<div
    class="modal fade"
    id="paymentModal"
    tabindex="-1"
    aria-labelledby="paymentModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header">
                <h5
                    class="modal-title fw-bold"
                    id="paymentModalLabel"
                >
                    Nominal Pembayaran
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="small text-secondary">
                        Total yang harus dibayar
                    </div>
                    <div
                        id="modalTotal"
                        class="fs-4 fw-bold text-success"
                    >
                        Rp0
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(5000)"
                        >
                            Rp5.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(10000)"
                        >
                            Rp10.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(15000)"
                        >
                            Rp15.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(20000)"
                        >
                            Rp20.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(25000)"
                        >
                            Rp25.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(30000)"
                        >
                            Rp30.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(35000)"
                        >
                            Rp35.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(40000)"
                        >
                            Rp40.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(45000)"
                        >
                            Rp45.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(50000)"
                        >
                            Rp50.000
                        </button>
                    </div>
                    <div class="col-4">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100 payment-option"
                            onclick="selectCashAmount(100000)"
                        >
                            Rp100.000
                        </button>
                    </div>
                    <div class="col-12">
                        <button
                            type="button"
                            class="btn btn-dark w-100"
                            onclick="showCustomPayment()"
                        >
                            <i class="bi bi-pencil-square me-1"></i>
                            Nominal Lainnya
                        </button>
                    </div>
                </div>
                <div
                    id="customPaymentInput"
                    class="mt-3 d-none"
                >
                    <label
                        for="customPayment"
                        class="form-label small fw-semibold"
                    >
                        Masukkan nominal pembayaran
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            Rp
                        </span>
                        <input
                            type="number"
                            id="customPayment"
                            class="form-control"
                            placeholder="Contoh: 75000"
                            min="1"
                        >
                    </div>
                    <button
                        type="button"
                        class="btn btn-success w-100 mt-2"
                        onclick="useCustomPayment()"
                    >
                        Gunakan Nominal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div
    class="modal fade"
    id="qrisModal"
    tabindex="-1"
    aria-labelledby="qrisModalLabel"
    aria-hidden="true"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header">
                <div>
                    <h5
                        class="modal-title fw-bold"
                        id="qrisModalLabel"
                    >
                        Pembayaran QRIS
                    </h5>
                    <div class="small text-secondary">
                        Scan QR menggunakan aplikasi pembayaran
                    </div>
                </div>
                <button
                    type="button"
                    class="btn-close"
                    onclick="closeQRISModal()"
                    aria-label="Close"
                ></button>
            </div>
            <div class="modal-body text-center">
                <div class="small text-secondary mb-1">
                    Total Pembayaran
                </div>
                <div
                    id="qrisAmount"
                    class="fs-3 fw-bold text-success mb-3"
                >
                    Rp0
                </div>
                <div
                    id="qrisContainer"
                    class="d-flex justify-content-center align-items-center bg-light rounded-4 p-3 mx-auto"
                    style="width: 270px; height: 270px;"
                >
                    <img
                        id="qrisImage"
                        src="{{ asset('images/QRIS.png') }}"
                        alt="QRIS Pembayaran"
                        class="img-fluid"
                        style="width: 240px; height: 240px; object-fit: contain;"
                    >
                </div>
                <div
                    id="qrisMessage"
                    class="small mt-3 text-success"
                >
                    Silakan scan QRIS untuk melakukan pembayaran.
                </div>
                <div class="alert alert-warning small text-start mt-3 mb-0">
                    <div class="fw-semibold mb-1">
                        <i class="bi bi-info-circle me-1"></i>
                        Konfirmasi Pembayaran
                    </div>
                    Pastikan pembayaran sudah masuk ke rekening atau
                    saldo QRIS sebelum menekan tombol Sukses.
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button
                        type="button"
                        class="btn btn-outline-secondary flex-fill"
                        onclick="downloadQR()"
                    >
                        <i class="bi bi-download me-1"></i>
                        Download
                    </button>
                </div>
                <button
                    type="button"
                    id="qrisSuccessButton"
                    class="btn btn-success w-100 mt-2"
                    onclick="confirmQRISPayment()"
                >
                    <i class="bi bi-check-circle me-1"></i>
                    Sukses
                </button>
                <button
                    type="button"
                    id="qrisCloseButton"
                    class="btn btn-light border w-100 mt-2"
                    onclick="closeQRISModal()"
                >
                    Belum Dibayar / Tutup
                </button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const products = @json($menu);
const qrisStaticUrl = "{{ asset('images/QRIS.png') }}";
let cart = [];
let selectedPayment = "Cash";
let isSavingTransaction = false;
function toggleMobileCart() {
    const orderPanel =
        document.querySelector(".order-panel");
    if (!orderPanel) {
        return;
    }
    orderPanel.classList.toggle("mobile-cart-open");
}
function formatRupiah(number) {
    return "Rp" + Number(number).toLocaleString("id-ID");
}
function displayProducts(data = products) {
    const container =
        document.getElementById("productContainer");
    container.innerHTML = "";
    if (data.length === 0) {
        container.innerHTML = `
            <div class="col-12">
                <div class="text-center text-secondary py-5">
                    <i class="bi bi-search fs-1 d-block mb-3"></i>
                    Menu tidak ditemukan
                </div>
            </div>
        `;
        return;
    }
    data.forEach(product => {
        const imageUrl = product.gambar
            ? "{{ asset('images') }}/" + product.gambar
            : "https://via.placeholder.com/500x300?text=Tidak+Ada+Gambar";
        container.innerHTML += `
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-3">
                    <div class="position-relative p-2">
                        <button
                            type="button"
                            class="btn btn-light rounded-circle position-absolute top-0 end-0 m-3 shadow-sm favorite"
                            onclick="favoriteProduct(this)"
                        >
                            ♡
                        </button>
                        <div
                            class="bg-success-subtle rounded-3 overflow-hidden"
                            style="height: 125px;"
                        >
                            <img
                                src="${imageUrl}"
                                alt="${product.nama_menu}"
                                class="w-100 h-100 object-fit-cover"
                            >
                        </div>
                    </div>
                    <div class="card-body pt-1">
                        <div class="fw-bold small">
                            ${product.nama_menu}
                        </div>
                        <div
                            class="text-secondary mt-1"
                            style="font-size: 10px;"
                        >
                            ${product.deskripsi ?? "Tidak ada deskripsi"}
                        </div>
                        <div
                            class="d-flex justify-content-between align-items-center mt-3"
                        >
                            <div>
                                <div class="text-success fw-bold small">
                                    ${formatRupiah(product.harga)}
                                </div>
                                <div
                                    class="text-secondary mt-1"
                                    style="font-size: 10px;"
                                >
                                    Stok: ${product.stok}
                                </div>
                            </div>
                            <button
                                type="button"
                                class="btn btn-success btn-sm"
                                onclick="addToCart(${product.id})"
                                ${Number(product.stok) === 0 ? "disabled" : ""}
                            >
                                Tambah
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
}
function addToCart(id) {
    const product = products.find(
        item => Number(item.id) === Number(id)
    );
    if (!product) {
        return;
    }
    const existing = cart.find(
        item => Number(item.id) === Number(id)
    );
    if (existing) {
        if (existing.qty >= Number(product.stok)) {
            alert("Stok menu tidak mencukupi");
            return;
        }
        existing.qty++;
    } else {
        cart.push({
            id: product.id,
            name: product.nama_menu,
            price: Number(product.harga),
            qty: 1,
            image: product.gambar
        });
    }
    displayCart();
}
function displayCart() {
    const container =
        document.getElementById("cartContainer");
    container.innerHTML = "";
    const mobileCartBadge =
        document.getElementById("mobileCartBadge");
    const totalItems =
        cart.reduce(
            (total, item) => total + Number(item.qty),
            0
        );
    if (mobileCartBadge) {
        mobileCartBadge.innerText = totalItems;
    }
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center text-secondary py-5">
                <div class="fs-1 mb-3">
                    🛒
                </div>
                Keranjang masih kosong
            </div>
        `;
        calculateTotal();
        return;
    }
    cart.forEach((item, index) => {
        const imageUrl = item.image
            ? "{{ asset('images') }}/" + item.image
            : "https://via.placeholder.com/100";
        container.innerHTML += `
            <div class="d-flex gap-2 py-2 border-bottom">
                <div
                    class="rounded-2 overflow-hidden flex-shrink-0"
                    style="width: 80px; height: 80px;"
                >
                    <img
                        src="${imageUrl}"
                        class="w-100 h-100 object-fit-cover"
                        alt="${item.name}"
                    >
                </div>
                <div class="flex-grow-1">
                    <div
                        class="fw-bold"
                        style="font-size: 14px;"
                    >
                        ${item.name}
                    </div>
                    <div
                        class="text-success"
                        style="font-size: 14px;"
                    >
                        ${formatRupiah(item.price)}
                    </div>
                    <div class="d-flex align-items-center gap-1 mt-2">
                        <button
                            type="button"
                            class="btn btn-outline-secondary btn-sm d-flex justify-content-center align-items-center p-0"
                            style="width: 22px; height: 22px;"
                            onclick="decreaseQuantity(${index})"
                        >
                            −
                        </button>
                        <span
                            class="d-flex justify-content-center align-items-center"
                            style="width: 22px; font-size: 11px;"
                        >
                            ${item.qty}
                        </span>
                        <button
                            type="button"
                            class="btn btn-outline-secondary btn-sm d-flex justify-content-center align-items-center p-0"
                            style="width: 22px; height: 22px;"
                            onclick="increaseQuantity(${index})"
                        >
                            +
                        </button>
                        <button
                            type="button"
                            class="btn btn-outline-danger btn-sm d-flex justify-content-center align-items-center p-0 ms-1"
                            style="width: 22px; height: 22px;"
                            onclick="removeItem(${index})"
                        >
                            <i
                                class="bi bi-trash"
                                style="font-size: 10px;"
                            ></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    calculateTotal();
}
function increaseQuantity(index) {
    const item = cart[index];
    const product = products.find(
        p => Number(p.id) === Number(item.id)
    );
    if (!product) {
        return;
    }
    if (item.qty < Number(product.stok)) {
        item.qty++;
    } else {
        alert("Stok menu tidak mencukupi");
    }
    displayCart();
}
function decreaseQuantity(index) {
    if (cart[index].qty > 1) {
        cart[index].qty--;
    } else {
        cart.splice(index, 1);
    }
    displayCart();
}
function removeItem(index) {
    cart.splice(index, 1);
    displayCart();
}
function calculateCurrentTotal() {
    let subtotal = 0;
    cart.forEach(item => {
        subtotal +=
            Number(item.price) *
            Number(item.qty);
    });
    const discount =
        subtotal >= 50000
            ? 5000
            : 0;
    const total =
        subtotal - discount;
    return {
        subtotal,
        discount,
        total
    };
}
function calculateTotal() {
    const {
        subtotal,
        discount,
        total
    } = calculateCurrentTotal();
    document.getElementById("itemsTotal").innerText =
        formatRupiah(subtotal);
    document.getElementById("discount").innerText =
        "-" + formatRupiah(discount);
    document.getElementById("grandTotal").innerText =
        formatRupiah(total);
    document.getElementById("modalTotal").innerText =
        formatRupiah(total);
    calculateChange();
}
function calculateChange() {
    if (selectedPayment !== "Cash") {
        document.getElementById("change").innerText =
            "Rp0";
        return;
    }
    const {
        total
    } = calculateCurrentTotal();
    const payment =
        Number(
            document.getElementById("payment").value
        ) || 0;
    const change =
        payment - total;
    document.getElementById("change").innerText =
        change >= 0
            ? formatRupiah(change)
            : "Kurang " +
              formatRupiah(Math.abs(change));
}
function selectPayment(button, method) {
    document
        .querySelectorAll(".payment-method")
        .forEach(item => {
            item.classList.remove(
                "active",
                "btn-dark"
            );
            item.classList.add(
                "btn-outline-secondary"
            );
        });
    button.classList.remove(
        "btn-outline-secondary"
    );
    button.classList.add(
        "active",
        "btn-dark"
    );
    selectedPayment = method;
    if (method === "Cash") {
        document
            .getElementById("cashInput")
            .classList.remove("d-none");
        document
            .getElementById("changeContainer")
            .classList.remove("d-none");
        calculateChange();
        return;
    }
    document
        .getElementById("cashInput")
        .classList.add("d-none");
    document
        .getElementById("changeContainer")
        .classList.add("d-none");
    document.getElementById("payment").value = "";
    document.getElementById("paymentPlaceholder").innerText =
        "Pilih nominal pembayaran";
    document
        .getElementById("paymentPlaceholder")
        .classList.add("text-secondary");
}
function selectCashAmount(amount) {
    document.getElementById("payment").value =
        amount;
    document.getElementById("paymentPlaceholder").innerText =
        formatRupiah(amount);
    document
        .getElementById("paymentPlaceholder")
        .classList.remove("text-secondary");
    calculateChange();
    const modalElement =
        document.getElementById("paymentModal");
    const modal =
        bootstrap.Modal.getInstance(modalElement);
    if (modal) {
        modal.hide();
    }
}
function showCustomPayment() {
    const customInput =
        document.getElementById("customPaymentInput");
    customInput.classList.remove("d-none");
    document
        .getElementById("customPayment")
        .focus();
}
function useCustomPayment() {
    const input =
        document.getElementById("customPayment");
    const amount =
        Number(input.value);
    if (!amount || amount <= 0) {
        alert(
            "Masukkan nominal pembayaran yang valid."
        );
        input.focus();
        return;
    }
    selectCashAmount(amount);
    input.value = "";
    document
        .getElementById("customPaymentInput")
        .classList.add("d-none");
}
function showStaticQRIS(amount) {
    if (!amount || Number(amount) <= 0) {
        alert(
            "Total pembayaran tidak valid."
        );
        return;
    }
    const modalElement =
        document.getElementById("qrisModal");
    const modal =
        bootstrap.Modal.getOrCreateInstance(
            modalElement
        );
    document.getElementById("qrisAmount").innerText =
        formatRupiah(amount);
    document.getElementById("qrisImage").src =
        qrisStaticUrl;
    document.getElementById("qrisMessage").innerText =
        "Silakan scan QRIS untuk melakukan pembayaran.";
    document.getElementById("qrisMessage").className =
        "small mt-3 text-success";
    const successButton =
        document.getElementById("qrisSuccessButton");
    const closeButton =
        document.getElementById("qrisCloseButton");
    successButton.disabled = false;
    successButton.innerHTML =
        '<i class="bi bi-check-circle me-1"></i> Sukses';
    closeButton.disabled = false;
    modal.show();
}
function closeQRISModal() {
    if (isSavingTransaction) {
        return;
    }
    const modalElement =
        document.getElementById("qrisModal");
    const modal =
        bootstrap.Modal.getInstance(
            modalElement
        );
    if (modal) {
        modal.hide();
    }
}
async function confirmQRISPayment() {
    if (isSavingTransaction) {
        return;
    }
    if (cart.length === 0) {
        alert(
            "Keranjang masih kosong."
        );
        closeQRISModal();
        return;
    }
    const {
        total
    } = calculateCurrentTotal();
    if (!total || total <= 0) {
        alert(
            "Total pembayaran tidak valid."
        );
        return;
    }
    const confirmed =
        confirm(
            "Pastikan uang pembayaran QRIS sudah masuk.\n\n" +
            "Total pembayaran: " +
            formatRupiah(total) +
            "\n\n" +
            "Apakah pembayaran sudah diterima?"
        );
    if (!confirmed) {
        return;
    }
    isSavingTransaction = true;
    const successButton =
        document.getElementById("qrisSuccessButton");
    const closeButton =
        document.getElementById("qrisCloseButton");
    successButton.disabled = true;
    closeButton.disabled = true;
    successButton.innerHTML =
        '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
    await saveTransaction(total, true);
}
function downloadQR() {
    const link =
        document.createElement("a");
    link.href =
        qrisStaticUrl;
    link.download =
        "QRIS.png";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
async function checkout() {
    if (cart.length === 0) {
        alert(
            "Keranjang masih kosong"
        );
        return;
    }
    const {
        total
    } = calculateCurrentTotal();
    if (!total || total <= 0) {
        alert(
            "Total pembayaran tidak valid."
        );
        return;
    }
    let payment = 0;
    if (selectedPayment === "Cash") {
        payment =
            Number(
                document.getElementById("payment").value
            ) || 0;
        if (payment <= 0) {
            alert(
                "Silakan pilih nominal pembayaran."
            );
            return;
        }
        if (payment < total) {
            alert(
                "Uang pembayaran tidak cukup.\n\n" +
                "Total: " +
                formatRupiah(total) +
                "\nPembayaran: " +
                formatRupiah(payment)
            );
            return;
        }
        await saveTransaction(
            payment,
            false
        );
        return;
    }
    if (selectedPayment === "QRIS") {
        showStaticQRIS(
            total
        );
        return;
    }
}
async function saveTransaction(payment, isQRIS = false) {
    if (isSavingTransaction && !isQRIS) {
        return;
    }
    if (!isQRIS) {
        isSavingTransaction = true;
    }
    try {
        const response =
            await fetch(
                "{{ route('transaksi.store') }}",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        cart:
                            cart.map(item => ({
                                id: item.id,
                                qty: item.qty
                            })),
                        metode_pembayaran:
                            selectedPayment,
                        payment:
                            payment
                    })
                }
            );
        const result =
            await response.json();
        if (
            !response.ok ||
            !result.success
        ) {
            alert(
                result.message ||
                "Transaksi gagal."
            );
            isSavingTransaction = false;
            if (isQRIS) {
                const successButton =
                    document.getElementById("qrisSuccessButton");
                const closeButton =
                    document.getElementById("qrisCloseButton");
                successButton.disabled = false;
                closeButton.disabled = false;
                successButton.innerHTML =
                    '<i class="bi bi-check-circle me-1"></i> Sukses';
            }
            return;
        }
        const transaksi =
            result.transaksi;
        let kodeTransaksi = "";
        if (
            Array.isArray(transaksi)
        ) {
            kodeTransaksi =
                transaksi
                    .map(
                        item =>
                            item.kode_transaksi
                    )
                    .join(", ");
        } else if (transaksi) {
            kodeTransaksi =
                transaksi.kode_transaksi;
        }
        if (isQRIS) {
            const modalElement =
                document.getElementById("qrisModal");
            const modal =
                bootstrap.Modal.getInstance(
                    modalElement
                );
            if (modal) {
                modal.hide();
            }
        }
        alert(
            "Transaksi berhasil!\n\n" +
            "Kode Transaksi: " +
            kodeTransaksi +
            "\nMetode: " +
            selectedPayment +
            "\nTotal: " +
            formatRupiah(
                calculateCurrentTotal().total
            )
        );
        resetAfterCheckout();
        isSavingTransaction = false;
    } catch (error) {
        console.error(
            error
        );
        alert(
            "Terjadi kesalahan saat menyimpan transaksi."
        );
        isSavingTransaction = false;
        if (isQRIS) {
            const successButton =
                document.getElementById("qrisSuccessButton");
            const closeButton =
                document.getElementById("qrisCloseButton");
            successButton.disabled = false;
            closeButton.disabled = false;
            successButton.innerHTML =
                '<i class="bi bi-check-circle me-1"></i> Sukses';
        }
    }
}
function resetAfterCheckout() {
    cart = [];
    document.getElementById("payment").value =
        "";
    document.getElementById("paymentPlaceholder").innerText =
        "Pilih nominal pembayaran";
    document
        .getElementById("paymentPlaceholder")
        .classList.add(
            "text-secondary"
        );
    document.getElementById("change").innerText =
        "Rp0";
    document.getElementById("customPayment").value =
        "";
    document
        .getElementById("customPaymentInput")
        .classList.add("d-none");
    selectedPayment =
        "Cash";
    document
        .querySelectorAll(".payment-method")
        .forEach(item => {
            item.classList.remove(
                "active",
                "btn-dark"
            );
            item.classList.add(
                "btn-outline-secondary"
            );
        });
    const cashButton =
        document.querySelector(
            '.payment-method[onclick*="Cash"]'
        );
    if (cashButton) {
        cashButton.classList.remove(
            "btn-outline-secondary"
        );
        cashButton.classList.add(
            "active",
            "btn-dark"
        );
    }
    document
        .getElementById("cashInput")
        .classList.remove("d-none");
    document
        .getElementById("changeContainer")
        .classList.remove("d-none");
    const successButton =
        document.getElementById("qrisSuccessButton");
    const closeButton =
        document.getElementById("qrisCloseButton");
    successButton.disabled = false;
    closeButton.disabled = false;
    successButton.innerHTML =
        '<i class="bi bi-check-circle me-1"></i> Sukses';
    displayProducts();
    displayCart();
    const orderPanel =
        document.querySelector(".order-panel");
    if (orderPanel) {
        orderPanel.classList.remove("mobile-cart-open");
    }
}
function resetCart() {
    if (isSavingTransaction) {
        return;
    }
    cart = [];
    document.getElementById("payment").value =
        "";
    document.getElementById("paymentPlaceholder").innerText =
        "Pilih nominal pembayaran";
    document
        .getElementById("paymentPlaceholder")
        .classList.add("text-secondary");
    document.getElementById("change").innerText =
        "Rp0";
    displayCart();
}
function filterCategory(category, button) {
    document
        .querySelectorAll(".category")
        .forEach(item => {
            item.classList.remove(
                "active",
                "btn-success"
            );
            item.classList.add(
                "btn-light"
            );
        });
    button.classList.remove(
        "btn-light"
    );
    button.classList.add(
        "active",
        "btn-success"
    );
    if (category === "Semua") {
        displayProducts(
            products
        );
    }
}
function searchProduct() {
    const keyword =
        document
            .getElementById("searchInput")
            .value
            .toLowerCase()
            .trim();
    const result =
        products.filter(product =>
            String(
                product.nama_menu
            )
            .toLowerCase()
            .includes(keyword)
        );
    displayProducts(
        result
    );
}
function favoriteProduct(button) {
    button.classList.toggle(
        "active"
    );
    button.innerText =
        button.classList.contains("active")
            ? "♥"
            : "♡";
}
displayProducts();
displayCart();
</script>
</body>
</html>