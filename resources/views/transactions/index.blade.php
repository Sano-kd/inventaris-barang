@extends('layouts.app')

@section('title', 'Riwayat Transaksi Barang')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1">Riwayat Transaksi Barang</h3>
        <p class="text-muted mb-0">Daftar transaksi barang masuk dan keluar beserta status dan pencariannya.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transactions.create', ['type' => 'masuk']) }}" class="btn btn-success">
            + Barang Masuk
        </a>
        <a href="{{ route('transactions.create', ['type' => 'keluar']) }}" class="btn btn-danger">
            - Barang Keluar
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('transactions.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="Kode TRX, barang, supplier, penerima...">
            </div>

            <div class="col-md-2">
                <label class="form-label">Jenis</label>
                <select name="type" class="form-select">
                    <option value="">Semua</option>
                    <option value="masuk" @selected(request('type') === 'masuk')>Masuk</option>
                    <option value="keluar" @selected(request('type') === 'keluar')>Keluar</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>

            <div class="col-md-1 d-flex align-items-end gap-1">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>

            @if (request()->anyFilled(['search', 'type', 'status', 'start_date', 'end_date']))
                <div class="col-12">
                    <a href="{{ route('transactions.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none">
                        Reset filter
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Pihak Terkait</th>
                    <th>Jumlah Item</th>
                    <th>Status</th>
                    <th>Petugas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $trx)
                    <tr>
                        <td class="fw-semibold">{{ $trx->transaction_code }}</td>
                        <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                        <td>
                            @if ($trx->type === 'masuk')
                                <span class="badge bg-success">Barang Masuk</span>
                            @else
                                <span class="badge bg-danger">Barang Keluar</span>
                            @endif
                        </td>
                        <td>
                            @if ($trx->type === 'masuk')
                                Supplier: {{ $trx->supplier->name ?? '-' }}
                            @else
                                Penerima: {{ $trx->recipient ?? '-' }}
                            @endif
                        </td>
                        <td>{{ $trx->details->sum('quantity') }} unit ({{ $trx->details->count() }} jenis)</td>
                        <td>
                            @if ($trx->status === 'aktif')
                                <span class="badge bg-primary">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Dibatalkan</span>
                            @endif
                        </td>
                        <td>{{ $trx->user->name ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('transactions.show', $trx) }}" class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            Belum ada data transaksi yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transactions->hasPages())
        <div class="card-footer">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection