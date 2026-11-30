<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">
                Sistem Inventaris Kantor
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Konten Dashboard -->
    <div class="container py-5">

        <div class="mb-4">
            <h3>Dashboard</h3>
            <p class="text-muted">
                Selamat datang di Sistem Informasi Inventaris Perlengkapan Kantor.
            </p>
        </div>

        <!-- Informasi Pengguna -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h5 class="mb-3">Informasi Pengguna</h5>

                <div class="row mb-2">
                    <div class="col-md-3 text-muted">Nama</div>
                    <div class="col-md-9 fw-semibold">
                        {{ auth()->user()->name }}
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 text-muted">Email</div>
                    <div class="col-md-9">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 text-muted">Role</div>
                    <div class="col-md-9">
                        <span class="badge bg-primary">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        <!-- Menu Sistem -->
        <h5 class="mt-5 mb-3">Menu Sistem</h5>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5>Kategori Barang</h5>
                        <p class="text-muted mb-0">
                            Mengelola kategori perlengkapan kantor.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5>Data Supplier</h5>
                        <p class="text-muted mb-0">
                            Mengelola informasi pemasok barang.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5>Data Barang</h5>
                        <p class="text-muted mb-0">
                            Mengelola data perlengkapan kantor.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <div class="alert alert-info mt-4">
            <strong>Informasi:</strong>
            Menu pengelolaan barang, kategori, supplier, dan transaksi
            akan diaktifkan setelah proses pengembangan fitur selesai.
        </div>

    </div>

</body>
</html>
