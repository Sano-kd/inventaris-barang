@extends('layouts.app')

@section('title', 'Laporan Inventaris & Stok Minimum')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1">Laporan Persediaan Barang</h3>
        <p class="text-muted mb-0">Ringkasan stok saat ini dan pemantauan batas stok minimum.</p>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-outline-secondary">
        Cetak Laporan
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Jenis Barang</div>
                <div class="fs-4 fw-bold">{{ $summary['total_items'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Unit Tersedia</div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total_units']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-warning">
            <div class="card-body">
                <div class="text-muted small">Stok ≤ Minimum</div>
                <div class="fs-4 fw-bold text-warning">{{ $summary['low_stock_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-danger">
            <div class="card-body">
                <div class="text-muted small">Stok Habis (0)</div>
                <div class="fs-4 fw-bold text-danger">{{ $summary['out_of_stock_count'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('reports.stock') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cari Barang</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="Kode atau nama barang...">
            </div>

            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Status Stok</label>
                <select name="stock_status" class="form-select">
                    <option value="">Semua Kondisi</option>
                    <option value="low" @selected(request('stock_status') === 'low')>Perlu Restok (≤ Minimum)</option>
                    <option value="empty" @selected(request('stock_status') === 'empty')>Stok Habis (0)</option>
                    <option value="safe" @selected(request('stock_status') === 'safe')>Aman (&gt; Minimum)</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-end">Stok Saat Ini</th>
                    <th class="text-end">Stok Minimum</th>
                    <th>Status Persediaan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    @php
                        $isEmpty = $item->stock <= 0;
                        $isLow = $item->stock <= $item->minimum_stock;
                    @endphp
                    <tr class="{{ $isEmpty ? 'table-danger' : ($isLow ? 'table-warning' : '') }}">
                        <td class="fw-semibold">{{ $item->item_code }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td class="text-end fw-semibold">{{ $item->stock }} {{ $item->unit }}</td>
                        <td class="text-end">{{ $item->minimum_stock }} {{ $item->unit }}</td>
                        <td>
                            @if ($isEmpty)
                                <span class="badge bg-danger">Habis</span>
                            @elseif ($isLow)
                                <span class="badge bg-warning text-dark">Menipis / Perlu Restok</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Tidak ada data barang yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($items->hasPages())
        <div class="card-footer">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection