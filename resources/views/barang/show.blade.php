<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <title>Detail Barang</title>
</head>

<body class="d-flex" style="min-height: 100vh;">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Sidebar --}}
    <x-sidebar></x-sidebar>

    {{-- Konten utama --}}
    <main class="flex-grow-1 p-4" style="overflow-y: auto;">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Detail Barang</h2>
                <div class="btn-group">
                    <a href="{{ route('barang.edit', $barang->idbarang) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 200px;">ID Barang</th>
                            <td>: {{ $barang->idbarang }}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>: {{ $barang->jenis }}
                                @if ($barang->jenis == 'M')
                                    - Medical
                                @elseif($barang->jenis == 'K')
                                    - Konsumsi
                                @elseif($barang->jenis == 'J')
                                    - Jasa
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <td>: {{ $barang->nama }}</td>
                        </tr>
                        <tr>
                            <th>ID Satuan</th>
                            <td>: {{ $barang->idsatuan }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>:
                                <span
                                    class="badge {{ $barang->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $barang->status == 1 ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td>: Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                        </tr>
                    </table>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="{{ route('barang.edit', $barang->idbarang) }}"
                            class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Edit Barang
                        </a>
                        <form action="{{ route('barang.destroy', $barang->idbarang) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Hapus Barang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
