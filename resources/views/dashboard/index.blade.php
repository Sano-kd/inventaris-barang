
@extends('layouts.app')

@section('title', 'Dashboard - Sistem Inventaris')

@section('content')

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard</h3>
        <p class="text-muted">
            Selamat datang di Sistem Informasi Inventaris Perlengkapan Kantor.
        </p>
    </div>

    <!-- Informasi Pengguna -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Informasi Pengguna</h5>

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
                <div class="col-md-3 text-muted">Hak Akses</div>
                <div class="col-md-9">
                    <span class="badge bg-primary">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
            </div>

        </div>
    </div>

    <!-- Menu Master Data -->
    <h5 class="fw-bold mb-3">Master Data</h5>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Kategori Barang</h5>
                    <p class="text-muted mb-0">
                        Mengelola kategori perlengkapan kantor.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Data Supplier</h5>
                    <p class="text-muted mb-0">
                        Mengelola informasi pemasok barang.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Data Barang</h5>
                    <p class="text-muted mb-0">
                        Mengelola perlengkapan kantor.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="alert alert-info mt-4">
        Fitur pengelolaan master data sedang dalam tahap pengembangan.
    </div>

@endsection
