@extends('layouts.app')

@section('title', $type === 'keluar' ? 'Input Barang Keluar' : 'Input Barang Masuk')

@section('content')
@php
    $currentType = old('type', $type);
    $rows = old('items', [
        ['item_id' => '', 'quantity' => 1, 'unit_price' => ''],
    ]);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">
            {{ $currentType === 'keluar' ? 'Form Transaksi Barang Keluar' : 'Form Transaksi Barang Masuk' }}
        </h3>
        <p class="text-muted mb-0">
            Stok barang akan diperbarui otomatis setelah transaksi disimpan.
        </p>
    </div>
    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
        Kembali ke Riwayat
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Periksa kembali input transaksi:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('transactions.store') }}" method="POST" id="transaction-form">
    @csrf

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">Informasi Transaksi</div>
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
                <select name="type" id="transaction-type" class="form-select" required>
                    <option value="masuk" @selected($currentType === 'masuk')>Barang Masuk</option>
                    <option value="keluar" @selected($currentType === 'keluar')>Barang Keluar</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                <input type="date" name="transaction_date"
                       value="{{ old('transaction_date', now()->toDateString()) }}"
                       class="form-control" required>
            </div>

            <div class="col-md-6" id="supplier-field">
                <label class="form-label">Supplier <span class="text-danger">*</span></label>
                <select name="supplier_id" class="form-select">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected((string) old('supplier_id') === (string) $supplier->id)>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 d-none" id="recipient-field">
                <label class="form-label">Penerima / Divisi <span class="text-danger">*</span></label>
                <input type="text" name="recipient" value="{{ old('recipient') }}"
                       class="form-control" placeholder="Contoh: Divisi Operasional / Budi">
            </div>

            <div class="col-12">
                <label class="form-label">Catatan</label>
                <textarea name="notes" rows="2" class="form-control"
                          placeholder="Catatan tambahan transaksi (opsional)">{{ old('notes') }}</textarea>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Daftar Barang Transaksi</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-row-btn">
                + Tambah Baris Barang
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="items-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 45%">Barang</th>
                            <th style="width: 18%">Jumlah</th>
                            <th style="width: 22%">Harga Satuan (Opsional)</th>
                            <th style="width: 15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="items-tbody">
                        @foreach ($rows as $index => $row)
                            <tr class="item-row">
                                <td>
                                    <select name="items[{{ $index }}][item_id]" class="form-select item-select" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}"
                                                    data-stock="{{ $item->stock }}"
                                                    data-unit="{{ $item->unit }}"
                                                    @selected((string) ($row['item_id'] ?? '') === (string) $item->id)>
                                                [{{ $item->item_code }}] {{ $item->name }} (Stok: {{ $item->stock }} {{ $item->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted stock-hint d-block mt-1"></small>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][quantity]"
                                           value="{{ $row['quantity'] ?? 1 }}"
                                           min="1" class="form-control" required>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0"
                                           name="items[{{ $index }}][unit_price]"
                                           value="{{ $row['unit_price'] ?? '' }}"
                                           class="form-control" placeholder="0.00">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('transaction-type');
    const supplierField = document.getElementById('supplier-field');
    const recipientField = document.getElementById('recipient-field');
    const tbody = document.getElementById('items-tbody');
    const addRowBtn = document.getElementById('add-row-btn');

    function togglePartyField() {
        if (typeSelect.value === 'keluar') {
            supplierField.classList.add('d-none');
            recipientField.classList.remove('d-none');
        } else {
            supplierField.classList.remove('d-none');
            recipientField.classList.add('d-none');
        }
    }

    function updateStockHint(row) {
        const select = row.querySelector('.item-select');
        const hint = row.querySelector('.stock-hint');
        const selected = select.options[select.selectedIndex];

        if (selected && selected.value) {
            const stock = selected.dataset.stock;
            const unit = selected.dataset.unit;
            hint.textContent = `Stok saat ini: ${stock} ${unit}`;
        } else {
            hint.textContent = '';
        }
    }

    function reindexRows() {
        const rows = tbody.querySelectorAll('.item-row');
        rows.forEach((row, idx) => {
            row.querySelector('.item-select').name = `items[${idx}][item_id]`;
            row.querySelector('input[name*="[quantity]"]').name = `items[${idx}][quantity]`;
            row.querySelector('input[name*="[unit_price]"]').name = `items[${idx}][unit_price]`;
        });
    }

    typeSelect.addEventListener('change', togglePartyField);
    togglePartyField();

    tbody.querySelectorAll('.item-row').forEach(updateStockHint);

    tbody.addEventListener('change', function (e) {
        if (e.target.classList.contains('item-select')) {
            updateStockHint(e.target.closest('.item-row'));
        }
    });

    tbody.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row-btn')) {
            const rows = tbody.querySelectorAll('.item-row');
            if (rows.length > 1) {
                e.target.closest('.item-row').remove();
                reindexRows();
            }
        }
    });

    addRowBtn.addEventListener('click', function () {
        const firstRow = tbody.querySelector('.item-row');
        const clone = firstRow.cloneNode(true);
        clone.querySelector('.item-select').value = '';
        clone.querySelector('input[name*="[quantity]"]').value = 1;
        clone.querySelector('input[name*="[unit_price]"]').value = '';
        clone.querySelector('.stock-hint').textContent = '';
        tbody.appendChild(clone);
        reindexRows();
    });
});
</script>
@endpush