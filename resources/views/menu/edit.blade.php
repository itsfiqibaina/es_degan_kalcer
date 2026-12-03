<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Poppins',sans-serif;background:#f8faf9}
        main{margin-left:82px}
        .preview-image{width:120px;height:120px;object-fit:cover}
        @media(max-width:786px){
            .container-fluid{padding-left:12px!important;padding-right:12px!important}
            main{margin-left:80px;width:calc(100% - 80px)}
            main>div:first-child{margin-bottom:1rem!important}
            main>div:first-child h4{font-size:1.15rem}
            .card{border-radius:1rem!important}
            .card-body{padding:1rem!important}
            .row.g-4{--bs-gutter-y:1rem;--bs-gutter-x:0}
            .col-md-6{width:100%}
            .form-label{font-size:.9rem}
            .form-control,.input-group-text{font-size:.875rem}
            .form-text{font-size:.75rem}
            textarea.form-control{min-height:120px}
            .preview-image{width:100px;height:100px}
            .d-flex.justify-content-end{flex-direction:column-reverse;gap:.5rem!important}
            .d-flex.justify-content-end .btn{width:100%;padding-left:1rem!important;padding-right:1rem!important}
        }
    </style>
</head>
<body>
<div class="container-fluid py-3 px-4">
    @include('layouts.sidebar_admin')
    <main>
        <div class="mb-4">
            <h4 class="fw-semibold mb-1">Ubah Menu</h4>
            <p class="text-secondary small mb-0">Perbarui informasi menu yang dipilih.</p>
        </div>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" class="form-control @error('nama_menu') is-invalid @enderror" placeholder="Masukkan nama menu">
                            @error('nama_menu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" class="form-control @error('harga') is-invalid @enderror" placeholder="Masukkan harga" min="0">
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stok" value="{{ old('stok', $menu->stok) }}" class="form-control @error('stok') is-invalid @enderror" placeholder="Masukkan stok" min="0">
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gambar Baru</label>
                            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @if($menu->gambar)
                            <div class="col-12">
                                <label class="form-label fw-semibold d-block">Gambar Saat Ini</label>
                                <img src="{{ asset('images/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="preview-image rounded-4 shadow-sm">
                            </div>
                        @endif
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Masukkan deskripsi menu">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.menu') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-success rounded-3 px-4">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>