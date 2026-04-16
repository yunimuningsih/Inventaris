<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SMK Wikrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Sidebar tetap di kiri, konten geser ke kanan */
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        }

        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: .5rem;
            overflow-x: hidden;
            overflow-y: auto;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar --}}
            <nav class="col-md-3 col-lg-2 d-md-block bg-primary sidebar p-3">
                <div class="sidebar-sticky">
                    <div class="mt-10 text-center">
                        <hr class="text-white-50">
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-1">
                            <li class="ms-3 small text-uppercase text-white-50 fw-bold">MENU</li>
                            <a href="{{ route('dashboard') }}"
                                class="nav-link text-white {{ Request::is('dashboard*') ?: '' }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item mb-1">
                            <li class="ms-3 small text-uppercase text-white-50 fw-bold">ITEMS DATA</li>
                            <a href="{{ route('admin.item.index') }}"
                                class="nav-link text-white {{ Request::is('items*') ?: '' }}">
                                Items
                            </a>
                        </li>

                        {{-- MENU KHUSUS OPERATOR (Role 2) --}}
                        @if (Auth::user()->role == 2)
                            <li class="nav-item mb-1">
                                <a href="{{ route('lending.index') }}"
                                    class="nav-link text-white {{ Request::is('lending*') ?: '' }}">
                                    Lending
                                </a>
                            </li>
                        @endif

                        {{-- MENU KHUSUS ADMIN (Role 1) --}}
                        @if (Auth::user()->role == 1)
                            <li class="nav-item mb-1">
                                <a href="{{ route('admin.category') }}"
                                    class="nav-link text-white {{ Request::is('categories*') ?: '' }}">
                                    Categories
                                </a>
                            </li>
                        @endif

                        <li class="ms-3 small text-uppercase text-white-50 fw-bold">Accounts</li>
                        <li class="nav-item">
                            <a class="nav-link text-white d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#userMenu" role="button">
                                <span>Users</span>
                                <span class="small">▾</span>
                            </a>

                            <div class="collapse {{ Request::is('accounts*') ? 'show' : '' }}" id="userMenu">
                                <ul class="nav flex-column ms-3">

                                    {{-- ADMIN --}}
                                    @if (Auth::user()->role == 1)
                                        <li class="nav-item">
                                            <a class="nav-link small {{ request()->is('accounts/admin*') ? 'text-white fw-bold' : 'text-white-50' }}"
                                                href="{{ route('admin.account.index', 'admin') }}">
                                                • Admin
                                            </a>
                                        </li>
                                    @endif

                                    {{-- OPERATOR --}}
                                    @if (Auth::user()->role == 2)
                                        <li class="nav-item">
                                            <a class="nav-link small {{ request()->is('accounts/operator*') ? 'text-white fw-bold' : 'text-white-50' }}"
                                                href="{{ route('admin.account.index', 'operator') }}">
                                                • Operator
                                            </a>
                                        </li>
                                    @endif

                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            {{-- Main Content --}}
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                {{-- Top Header --}}
                <header
                    class="d-flex justify-content-between align-items-center py-3 mb-4 border-bottom bg-white px-3 mx-n4 shadow-sm">
                    <span class="text-muted small">Halo, <strong>{{ Auth::user()->name }} Wikrama</strong></span>

                    <div class="dropdown">
                        <button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button"
                            data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li>
                                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </header>

                {{-- Content Area --}}
                <div class="card-body p-4">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- JS Bootstrap (Wajib buat Dropdown Logout) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
