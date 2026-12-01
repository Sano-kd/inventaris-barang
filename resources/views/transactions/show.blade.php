@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->transaction_code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1">Detail Transaksi: {{ $transaction->transaction_code }}</h3>
        <p class="text-muted mb-0">Rincian barang dan status transaksi.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
            Kembali ke Riwayat
        </a>
        @if ($transaction->status === 'aktif')
            <form action="{{ route('transactions.cancel', $transaction) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin membatalkan transaksi ini? Stok barang akan dikembalikan otomatis.');">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-danger">
                    Batalkan Transaksi
                </button>
            </form>
        @endif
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
    <div class="card-body row g-3">
        <div class="col-md-4">
            <div class="text-muted small">Jenis Transaksi</div>
            <div class="fw-semibold">
                {{ $transaction->type === 'masuk' ? 'Barang Masuk' : 'Barang Keluar' }}
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">Tanggal Transaksi</div>
            <div class="fw-semibold">{{ $transaction->transaction_date->format('d/m/Y') }}</div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">Status</div>
            <div>
                @if ($transaction->status === 'aktif')
                    <span class="badge bg-primary">Aktif</span>
                @else
                    <span class="badge bg-secondary">Dibatalkan</span>
                @endif
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">{{ $transaction->type === 'masuk' ? 'Supplier' : 'Penerima' }}</div>
            <div class="fw-semibold">
                {{ $transaction->type === 'masuk' ? ($transaction->supplier->name ?? '-') : ($transaction->recipient ?? '-') }}
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">Dicatat Oleh</div>
            <div class="fw-semibold">{{ $transaction->user->name ?? '-' }}</div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">Catatan</div>
            <div>{{ $transaction->notes ?: '-' }}</div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Daftar Barang</div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->details as $detail)
                    @php
                        $subtotal = $detail->unit_price !== null
                            ? (float) $detail->unit_price * (int) $detail->quantity
                            : null;
                    @endphp
                    <tr>
                        <td>{{ $detail->item->item_code ?? '-' }}</td>
                        <td>{{ $detail->item->name ?? '-' }}</td>
                        <td>{{ $detail->item->category->name ?? '-' }}</td>
                        <td class="text-end">{{ $detail->quantity }} {{ $detail->item->unit ?? '' }}</td>
                        <td class="text-end">
                            {{ $detail->unit_price !== null ? 'Rp ' . number_format((float) $detail->unit_price, 2, ',', '.') : '-' }}
                        </td>
                        <td class="text-end">
                            {{ $subtotal !== null ? 'Rp ' . number_format($subtotal, 2, ',', '.') : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection