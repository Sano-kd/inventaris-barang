@extends('layouts.app')

@section('title', 'Dashboard - Sistem Inventaris')

@push('styles')
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .dashboard-header {
        margin-bottom: 28px;
    }

    .dashboard-subtitle {
        color: #718096;
        font-size: 14px;
    }

    .stat-card {
        border: none;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
    }

    .stat-label {
        color: #718096;
        font-size: 13px;
        font-weight: 500;
    }

    .stat-value {
        color: #1a202c;
        font-size: 28px;
        font-weight: 700;
        margin-top: 5px;
    }

    .dashboard-section-title {
        color: #1a202c;
        font-size: 17px;
        font-weight: 700;
    }

    .user-card {
        border: none;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
    }
</style>
@endpush

@section('content')

    <!-- Header Dashboard -->
    <div class="dashboard-header">
        <h3 class="fw-bold mb-2">Dashboard</h3>

        <p class="dashboard-subtitle mb-0">
            Selamat datang, {{ auth()->user()->name }}.
            Berikut ringkasan inventaris perlengkapan kantor.
        </p>
    </div>

    <!-- Statistik -->
    <div class="row g-4 mb-4">

        <!-- Total Barang -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Barang</div>
                            <div class="stat-value">{{ $totalItems }}</div>
                        </div>

                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>

                    <small class="text-muted">Jenis barang terdaftar</small>
                </div>
            </div>
        </div>

        <!-- Total Kategori -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Kategori</div>
                            <div class="stat-value">{{ $totalCategories }}</div>
                        </div>

                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-grid"></i>
                        </div>
                    </div>

                    <small class="text-muted">Kategori perlengkapan</small>
                </div>
            </div>
        </div>

        <!-- Total Supplier -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Supplier</div>
                            <div class="stat-value">{{ $totalSuppliers }}</div>
                        </div>

                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-truck"></i>
                        </div>
                    </div>

                    <small class="text-muted">Pemasok terdaftar</small>
                </div>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Stok Menipis</div>
                            <div class="stat-value">{{ $lowStockItems }}</div>
                        </div>

                        <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>

                    <small class="text-muted">Barang mencapai batas minimum</small>
                </div>
            </div>
        </div>

    </div>


    <!-- Grafik Transaksi -->
    <div class="card user-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="dashboard-section-title mb-1">
                        <i class="bi bi-bar-chart-line me-2"></i>
                        Grafik Transaksi Barang
                    </h5>
                    <small class="text-muted">
                        Rekap jumlah unit barang masuk dan keluar selama 6 bulan terakhir
                    </small>
                </div>

                <div class="d-flex gap-3 mt-2 mt-md-0">
                    <small>
                        <span class="badge bg-success">&nbsp;</span>
                        Barang Masuk
                    </small>
                    <small>
                        <span class="badge bg-danger">&nbsp;</span>
                        Barang Keluar
                    </small>
                </div>
            </div>

            <div style="position: relative; height: 320px;">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>
    </div>


    <!-- Daftar Barang dengan Stok Menipis -->
    <div class="card user-card mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div>
                    <h5 class="dashboard-section-title mb-1">
                        <i class="bi bi-exclamation-triangle me-2 text-danger"></i>
                        Barang dengan Stok Menipis
                    </h5>
                    <small class="text-muted">
                        Daftar barang yang mencapai batas minimum stok
                    </small>
                </div>

                <a href="{{ route('items.index') }}"
                   class="btn btn-outline-primary btn-sm mt-2 mt-md-0">
                    Lihat Semua Barang
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lowStockItemList as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $item->item_code }}
                                </td>

                                <td>{{ $item->name }}</td>

                                <td>
                                    {{ $item->category->name ?? '-' }}
                                </td>

                                <td class="fw-bold text-danger">
                                    {{ $item->stock }} {{ $item->unit }}
                                </td>

                                <td>
                                    {{ $item->minimum_stock }} {{ $item->unit }}
                                </td>

                                <td>
                                    @if ($item->stock == 0)
                                        <span class="badge bg-danger">
                                            Stok Habis
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Stok Menipis
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-check-circle text-success fs-3 d-block mb-2"></i>
                                    <span class="text-muted">
                                        Semua barang memiliki stok di atas batas minimum.
                                    </span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($lowStockItemList->count() >= 10)
                <div class="text-muted small mt-3">
                    Menampilkan maksimal 10 barang dengan stok terendah.
                </div>
            @endif

        </div>
    </div>


    <!-- Riwayat Transaksi Terbaru -->
    <div class="card user-card mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div>
                    <h5 class="dashboard-section-title mb-1">
                        <i class="bi bi-clock-history me-2"></i>
                        Transaksi Terbaru
                    </h5>
                    <small class="text-muted">
                        Lima aktivitas transaksi inventaris terakhir
                    </small>
                </div>

                <a href="{{ route('transactions.index') }}"
                   class="btn btn-outline-primary btn-sm mt-2 mt-md-0">
                    Lihat Semua Transaksi
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Supplier / Penerima</th>
                            <th>Total Unit</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($latestTransactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $transaction->transaction_code }}
                                </td>

                                <td>
                                    {{ $transaction->transaction_date->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if ($transaction->type === 'masuk')
                                        <span class="badge bg-success">
                                            Barang Masuk
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Barang Keluar
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($transaction->type === 'masuk')
                                        {{ $transaction->supplier->name ?? '-' }}
                                    @else
                                        {{ $transaction->recipient ?? '-' }}
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    {{ $transaction->details_sum_quantity ?? 0 }}
                                </td>

                                <td>
                                    @if ($transaction->status === 'aktif')
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('transactions.show', $transaction) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted d-block mb-2"></i>
                                    <span class="text-muted">
                                        Belum ada transaksi inventaris.
                                    </span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>


    <!-- Informasi Pengguna -->
    <div class="card user-card">
        <div class="card-body p-4">
            <h5 class="dashboard-section-title mb-3">
                <i class="bi bi-person-circle me-2"></i>
                Informasi Pengguna
            </h5>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Nama</div>
                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Email</div>
                    <div class="fw-semibold">{{ auth()->user()->email }}</div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Hak Akses</div>
                    <div>
                        <span class="badge bg-primary">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartCanvas = document.getElementById('transactionChart');

    new Chart(chartCanvas, {
        type: 'bar',

        data: {
            labels: @json($chartLabels),

            datasets: [
                {
                    label: 'Barang Masuk',
                    data: @json($chartMasuk),
                    backgroundColor: 'rgba(25, 135, 84, 0.75)',
                    borderColor: 'rgb(25, 135, 84)',
                    borderWidth: 1,
                    borderRadius: 6
                },
                {
                    label: 'Barang Keluar',
                    data: @json($chartKeluar),
                    backgroundColor: 'rgba(220, 53, 69, 0.75)',
                    borderColor: 'rgb(220, 53, 69)',
                    borderWidth: 1,
                    borderRadius: 6
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    enabled: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Unit Barang'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush
