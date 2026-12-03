<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Pesanan - Kasir Kelapa Muda</title>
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

        .card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        }

        .menu-item {
            padding: 16px 0;
            border-bottom: 1px dashed #dee2e6;
        }

        .menu-item:last-child {
            border-bottom: 0;
        }

        .menu-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .menu-name {
            font-size: 14px;
            font-weight: 600;
        }

        .menu-price {
            font-size: 12px;
            color: #6c757d;
        }

        .form-control,
        .form-select {
            font-size: 13px;
            border-radius: 9px;
        }

        .quantity-input {
            width: 75px;
            text-align: center;
        }

        .summary-title {
            font-size: 15px;
            font-weight: 700;
        }

        .summary-label {
            font-size: 13px;
            color: #6c757d;
        }

        .summary-value {
            font-size: 14px;
            font-weight: 600;
        }

        .total-value {
            font-size: 19px;
            font-weight: 700;
        }

        .btn {
            font-size: 13px;
            border-radius: 9px;
        }

        .alert {
            font-size: 13px;
            border: 0;
        }

        .add-menu-box {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
        }

        @media (max-width: 576px) {
            .main-content {
                margin-left: 82px;
                padding: 15px !important;
            }

            .page-title {
                font-size: 21px;
            }
        }
    </style>
</head>
<body>
    @include('layouts.sidebar_kasir')

    <main class="main-content p-4">
        @if(session('error'))
            <div class="alert alert-danger shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-1">Ubah Pesanan</h1>
                <div class="page-subtitle">Ubah menu dan jumlah pesanan pelanggan</div>
            </div>
            <a href="{{ route('kasir.pesanan') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <div class="small text-secondary">No. Pesanan</div>
                            <div class="fw-bold text-primary">#{{ $transaksi->kode_transaksi }}</div>
                        </div>

                        <form action="{{ route('pesanan.update', $transaksi->id) }}" method="POST" id="editPesananForm">
                            @csrf
                            @method('PATCH')

                            <div id="menuContainer">
                                @foreach($transaksi->menu ?? [] as $index => $menu)
                                    <div class="menu-item menu-row" data-id="{{ $menu['id_menu'] }}">
                                        <input type="hidden" name="menu[{{ $index }}][id]" value="{{ $menu['id_menu'] }}">

                                        <div class="d-flex align-items-center gap-3">
                                            <div class="menu-icon bg-success-subtle text-success">
                                                <i class="bi bi-cup-straw"></i>
                                            </div>

                                            <div class="flex-grow-1">
                                                <div class="menu-name">{{ $menu['nama_menu'] ?? 'Menu tidak tersedia' }}</div>
                                                <div class="menu-price">
                                                    Rp{{ number_format($menu['harga'] ?? 0, 0, ',', '.') }}
                                                </div>
                                            </div>

                                            <div>
                                                <input
                                                    type="number"
                                                    name="menu[{{ $index }}][jumlah]"
                                                    class="form-control quantity-input jumlah-menu"
                                                    value="{{ $menu['jumlah'] ?? 1 }}"
                                                    min="0"
                                                    data-harga="{{ $menu['harga'] ?? 0 }}"
                                                >
                                            </div>

                                            <div class="text-end" style="min-width: 120px;">
                                                <div class="fw-semibold subtotal-menu">
                                                    Rp{{ number_format($menu['subtotal'] ?? 0, 0, ',', '.') }}
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-sm btn-outline-danger btn-action remove-menu" title="Hapus Menu">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="add-menu-box mt-4">
                                <div class="fw-semibold mb-2">
                                    <i class="bi bi-plus-circle text-primary me-1"></i>
                                    Tambah Menu
                                </div>

                                <div class="input-group">
                                    <select id="menuSelect" class="form-select">
                                        <option value="">Pilih menu...</option>
                                        @foreach($menus as $menu)
                                            <option
                                                value="{{ $menu->id }}"
                                                data-nama="{{ $menu->nama_menu }}"
                                                data-harga="{{ $menu->harga }}"
                                                data-stok="{{ $menu->stok }}"
                                            >
                                                {{ $menu->nama_menu }} - Rp{{ number_format($menu->harga, 0, ',', '.') }} (Stok: {{ $menu->stok }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <input type="number" id="menuQty" class="form-control" value="1" min="1" style="max-width: 90px;">

                                    <button type="button" class="btn btn-primary" id="addMenu">
                                        <i class="bi bi-plus-lg me-1"></i>Tambah
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('kasir.pesanan') }}" class="btn btn-light px-4">Batal</a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="summary-title mb-4">Ringkasan Pesanan</div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="summary-label">Subtotal</span>
                            <span class="summary-value" id="subtotal">Rp0</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="summary-label">Diskon</span>
                            <span class="summary-value text-danger" id="diskon">-Rp0</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total</span>
                            <span class="total-value text-success" id="total">Rp0</span>
                        </div>

                        <div class="alert alert-warning mt-4 mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Jumlah stok akan otomatis disesuaikan setelah perubahan pesanan disimpan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const menuContainer = document.getElementById('menuContainer');
        const menuSelect = document.getElementById('menuSelect');
        const menuQty = document.getElementById('menuQty');
        const addMenuButton = document.getElementById('addMenu');
        const subtotalElement = document.getElementById('subtotal');
        const diskonElement = document.getElementById('diskon');
        const totalElement = document.getElementById('total');

        let menuIndex = {{ count($transaksi->menu ?? []) }};

        function formatRupiah(value) {
            return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
        }

        function hitungTotal() {
            let subtotal = 0;

            document.querySelectorAll('.menu-row').forEach(row => {
                const input = row.querySelector('.jumlah-menu');
                const harga = parseInt(input.dataset.harga) || 0;
                const jumlah = parseInt(input.value) || 0;
                const subtotalItem = harga * jumlah;

                subtotal += subtotalItem;

                row.querySelector('.subtotal-menu').textContent = formatRupiah(subtotalItem);
            });

            const diskon = subtotal >= 50000 ? 5000 : 0;
            const total = subtotal - diskon;

            subtotalElement.textContent = formatRupiah(subtotal);
            diskonElement.textContent = '-' + formatRupiah(diskon);
            totalElement.textContent = formatRupiah(total);
        }

        function cekMenuSudahAda(id) {
            return document.querySelector(`.menu-row[data-id="${id}"]`);
        }

        addMenuButton.addEventListener('click', function() {
            const selectedOption = menuSelect.options[menuSelect.selectedIndex];
            const id = menuSelect.value;
            const nama = selectedOption.dataset.nama;
            const harga = parseInt(selectedOption.dataset.harga) || 0;
            const stok = parseInt(selectedOption.dataset.stok) || 0;
            const jumlah = parseInt(menuQty.value) || 0;

            if (!id) {
                alert('Silakan pilih menu terlebih dahulu.');
                return;
            }

            if (jumlah <= 0) {
                alert('Jumlah menu harus lebih dari 0.');
                return;
            }

            const menuLama = cekMenuSudahAda(id);

            if (menuLama) {
                const inputJumlah = menuLama.querySelector('.jumlah-menu');
                const jumlahLama = parseInt(inputJumlah.value) || 0;
                const jumlahBaru = jumlahLama + jumlah;

                inputJumlah.value = jumlahBaru;
                hitungTotal();
                menuSelect.value = '';
                menuQty.value = 1;
                return;
            }

            const row = document.createElement('div');

            row.className = 'menu-item menu-row';
            row.dataset.id = id;

            row.innerHTML = `
                <input type="hidden" name="menu[${menuIndex}][id]" value="${id}">
                <div class="d-flex align-items-center gap-3">
                    <div class="menu-icon bg-success-subtle text-success">
                        <i class="bi bi-cup-straw"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="menu-name">${nama}</div>
                        <div class="menu-price">${formatRupiah(harga)}</div>
                    </div>
                    <div>
                        <input type="number" name="menu[${menuIndex}][jumlah]" class="form-control quantity-input jumlah-menu" value="${jumlah}" min="0" data-harga="${harga}">
                    </div>
                    <div class="text-end" style="min-width: 120px;">
                        <div class="fw-semibold subtotal-menu">${formatRupiah(harga * jumlah)}</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-action remove-menu" title="Hapus Menu">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;

            menuContainer.appendChild(row);

            menuIndex++;
            menuSelect.value = '';
            menuQty.value = 1;

            hitungTotal();
        });

        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('jumlah-menu')) {
                hitungTotal();
            }
        });

        document.addEventListener('click', function(e) {
            const button = e.target.closest('.remove-menu');

            if (!button) {
                return;
            }

            const row = button.closest('.menu-row');
            const input = row.querySelector('.jumlah-menu');

            input.value = 0;
            row.style.display = 'none';

            hitungTotal();
        });

        hitungTotal();
    </script>
</body>
</html>