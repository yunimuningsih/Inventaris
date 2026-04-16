<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - SMK Wikrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fffffffd; font-family: sans-serif; }
        .navbar { background: #fffdfd; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg px-4 py-3">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold">Inventory Wikrama</span>
            <div class="ms-auto">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger text-decoration-none font-weight-bold">Logout</button>
                    </form>
                @else
                    {{-- Pindah ke halaman login terpisah --}}
                    <a href="{{ route('login') }}" class="btn btn-primary fw-bold">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container text-center" style="margin-top: 150px;">
        <h1 class="fw-bold" style="font-size 3rem;">Inventory Management of</h1>
        <h1 class="fw-bold" style="font-size 3rem;">SMK Wikrama</h1>
        <p class="text-muted mt-3">Management of incoming and outgoing items of SMK Wikrama Bogor.</p>
    </div>

</body>
</html>
