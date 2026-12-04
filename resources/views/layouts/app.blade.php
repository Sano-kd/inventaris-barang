<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Inventaris')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #212529;
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .menu-label {
            color: #6c757d;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 20px 0 10px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container-fluid px-3">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                Sistem Inventaris Kantor
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white d-none d-sm-inline">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <aside class="col-12 col-md-3 col-lg-2 sidebar p-3">

            <button class="btn btn-outline-light d-md-none w-100 mb-3"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#sidebarMenu"
                    aria-expanded="false"
                    aria-controls="sidebarMenu">
                <i class="bi bi-list me-2"></i>
                Menu Navigasi
            </button>

            <div class="collapse d-md-block" id="sidebarMenu">

                <div class="text-white fw-bold mb-3">
                    MENU UTAMA
                </div>

                <nav class="nav flex-column">

                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    @if (auth()->user()->role === 'admin')
                        <div class="menu-label">Master Data</div>

                        <a href="{{ route('categories.index') }}"
                           class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            Kategori Barang
                        </a>

                        <a href="{{ route('suppliers.index') }}"
                           class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                            Data Supplier
                        </a>

                        <a href="{{ route('items.index') }}"
                           class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                            Data Barang
                        </a>
                    @endif


                    <div class="menu-label">Transaksi</div>

                    <a href="{{ route('transactions.create', ['type' => 'masuk']) }}"
                       class="nav-link {{ request()->routeIs('transactions.create') && request('type') !== 'keluar' ? 'active' : '' }}">
                        Barang Masuk
                    </a>

                    <a href="{{ route('transactions.create', ['type' => 'keluar']) }}"
                       class="nav-link {{ request()->routeIs('transactions.create') && request('type') === 'keluar' ? 'active' : '' }}">
                        Barang Keluar
                    </a>

                    <a href="{{ route('transactions.index') }}"
                       class="nav-link {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.show') ? 'active' : '' }}">
                        Riwayat Transaksi
                    </a>

                    <div class="menu-label">Laporan</div>

                    <a href="{{ route('reports.stock') }}"
                       class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        Laporan Inventaris
                    </a>

                </nav>

            </div>
        </aside>

            <!-- Konten -->
            <main class="col-md-9 col-lg-10 main-content">

                @yield('content')

            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
