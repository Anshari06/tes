<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <title>Tambah Barang</title>
</head>

<body class="d-flex" style="min-height: 100vh;">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Sidebar --}}
    <x-sidebar></x-sidebar>

    {{-- Konten utama --}}
    <main class="flex-grow-1 p-4" style="overflow-y: auto;">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Tambah Barang Baru</h2>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="jenis" class="form-label">Jenis <span
                                    class="text-danger">*</span></label>
                            <select class="form-select @error('jenis') is-invalid @enderror"
                                id="jenis" name="jenis" required>
                                <option value="">Pilih Jenis</option>
                                <option value="M" {{ old('jenis') == 'M' ? 'selected' : '' }}>M
                                    - Medical</option>
                                <option value="K" {{ old('jenis') == 'K' ? 'selected' : '' }}>K
                                    - Konsumsi</option>
                                <option value="J" {{ old('jenis') == 'J' ? 'selected' : '' }}>J
                                    - Jasa</option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Barang <span
                                    class="text-danger">*</span></label>
                            <input type="text"
                                class="form-control @error('nama') is-invalid @enderror"
                                id="nama" name="nama" value="{{ old('nama') }}"
                                placeholder="Masukkan nama barang" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="idsatuan" class="form-label">ID Satuan <span
                                    class="text-danger">*</span></label>
                            <select class="form-select @error('idsatuan') is-invalid @enderror"
                                id="idsatuan" name="idsatuan" required>
                                <option value="">Pilih Satuan</option>
                                <option value="1"
                                    {{ old('idsatuan') == '1' ? 'selected' : '' }}>1 - Pcs</option>
                                <option value="2"
                                    {{ old('idsatuan') == '2' ? 'selected' : '' }}>2 - Box</option>
                                <option value="3"
                                    {{ old('idsatuan') == '3' ? 'selected' : '' }}>3 - Unit
                                </option>
                            </select>
                            @error('idsatuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span
                                    class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                                <option value="1"
                                    {{ old('status') == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0"
                                    {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number"
                                    class="form-control @error('harga') is-invalid @enderror"
                                    id="harga" name="harga" value="{{ old('harga') }}"
                                    placeholder="0" min="0" required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Simpan
                            </button>
                            <a href="{{ route('barang.index') }}"
                                class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
