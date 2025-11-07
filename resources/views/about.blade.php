<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    {{-- <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"> --}}
    <title>About!</title>
</head>

<body class="d-flex" style="min-height: 100vh;">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

    {{-- Navbar CSS & markup moved to partial --}}
    {{-- Sidebar mentok kiri --}}
    <x-sidebar></x-sidebar>

    <main class="flex-grow-1 p-4" style="overflow-y: auto;">
        <section class="card border mb-4">
            <div class="card-body">
                <h2>Halo {{ $owner }} </h2>

                <x-layout><b>About</b></x-layout>
            </div>
        </section>

        <section class="card border mb-4">
            <div class="card-body">
                <h2>Hitung Rupiah</h2>

                {{-- show result if present --}}
                @if (session('result'))
                    <div class="alert alert-success">{!! session('result') !!}</div>
                @endif

                {{-- validation errors --}}
                @if ($errors->has('value'))
                    <div class="alert alert-danger">{{ $errors->first('value') }}</div>
                @endif

                <form method="POST" action="{{ route('hitung') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nilai</label>
                        <input type="text" name="value" class="form-control"
                            value="{{ old('value') }}">
                    </div>
                    <button class="btn btn-primary">Hitung</button>
                </form>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Hasil</h5>
                    @if (session('result'))
                        <p class="mb-0">{!! session('result') !!}</p>
                    @else
                        <p class="text-muted mb-0">Belum ada hasil. Masukkan angka lalu klik
                            "Hitung".</p>
                    @endif

                    <hr>
                    <h6 class="mt-3">Konversi Rupiah ke Number</h6>
                    <form method="POST" action="{{ route('rupiah.to.number') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Rupiah (contoh: Rp 1.234.567)</label>
                            <input type="text" name="rupiah" class="form-control"
                                value="{{ old('rupiah') }}">
                        </div>
                        <button class="btn btn-secondary">Konversi</button>
                    </form>

                    @if (session('converted'))
                        <div class="alert alert-info mt-3">Nilai numeric:
                            <strong>{{ session('converted') }}</strong>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h2> Generate Random String </h2>

                    {{-- Generate random string --}}
                    @if (session('random'))
                        <div class="alert alert-success">Random:
                            <strong>{{ session('random') }}</strong></div>
                    @endif
                    <form method="POST" action="{{ route('generate.random') }}" class="mb-3">
                        @csrf
                        <label class="form-label">Panjang (length)</label>
                        <input type="number" name="length" class="form-control mb-2"
                            value="10" min="1" max="256">
                        <button class="btn btn-primary">Generate</button>
                    </form>

                    {{-- Get token --}}
                    @if (session('token'))
                        <div class="alert alert-info">Token: <strong>{{ session('token') }}</strong>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('get.token') }}" class="mb-3">
                        @csrf
                        <button class="btn btn-outline-secondary">Get Token</button>
                    </form>

                    {{-- Send telegram message --}}
                    @if (session('telegram'))
                        @if (session('telegram') == 'sent')
                            <div class="alert alert-success">Telegram: Terkirim</div>
                        @else
                            <div class="alert alert-danger">Telegram: Gagal mengirim</div>
                        @endif
                    @endif
                    <form method="POST" action="{{ route('send.telegram') }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Chat ID</label>
                            <input type="text" name="chat_id" class="form-control"
                                value="{{ old('chat_id') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Message</label>
                            <input type="text" name="message" class="form-control"
                                value="{{ old('message') }}">
                        </div>
                        <button class="btn btn-success">Kirim Telegram</button>
                    </form>
                </div>
            </div>

        </section>

    </main>
</body>

</html>
