<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory Wikrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffeaea;
            font-family: sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        /* .card-body {
            color: #e4c3c3;
        } */
        .card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <div class="container">
        {{-- Pesan kalau logout berhasil --}}
        @if (Session::get('success'))
            <div class="alert alert-success w-50 mx-auto mb-3">{{ Session::get('success') }}</div>
        @endif

        <form action="{{ route('login.auth') }}" class="card w-50 d-block mx-auto" method="POST">
            @csrf

            <div class="card-body p-5">
                <h1 class="card-title text-center mb-4" style="font-weight:bold;">LOGIN</h1>

                {{-- Notifikasi kalau login gagal --}}
                @if (Session::get('failed'))
                    <div class="alert alert-danger py-2 small">{{ Session::get('failed') }}</div>
                @endif

                <div class="mb-3">
                    <label for="email" class="form-label">Email : </label>
                    <input class="form-control @error('email') is-invalid @enderror"
                           type="email" name="email" id="email" value="{{ old('email') }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password : </label>
                    <input class="form-control" type="password" name="password" id="password">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button class="btn btn-primary w-100 py-2" type="submit">Login</button>

                <div class="text-center mt-3">
                    <a href="/" class="text-decoration-none small text-muted">← Kembali ke Beranda</a>
                </div>
            </div>
        </form>
    </div>

</body>
</html>
