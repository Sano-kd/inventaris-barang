@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<h3 class="fw-bold mb-1">Edit Barang</h3>
<p class="text-muted mb-4">Perbarui informasi perlengkapan kantor.</p>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori Barang *</label>

                    <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kode Barang *</label>

                    <input type="text"
                           name="item_code"
                           class="form-control @error('item_code') is-invalid @enderror"
                           value="{{ old('item_code', $item->item_code) }}"
                           required>

                    @error('item_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Barang *</label>

                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $item->name) }}"
                       required>

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>

                <textarea name="description"
                          rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Satuan *</label>

                    <input type="text"
                           name="unit"
                           class="form-control @error('unit') is-invalid @enderror"
                           value="{{ old('unit', $item->unit) }}"
                           required>

                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stok Minimum *</label>

                    <input type="number"
                           name="minimum_stock"
                           min="0"
                           class="form-control @error('minimum_stock') is-invalid @enderror"
                           value="{{ old('minimum_stock', $item->minimum_stock) }}"
                           required>

                    @error('minimum_stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Stok Saat Ini</label>

                <input type="number"
                       class="form-control"
                       value="{{ $item->stock }}"
                       disabled>

                <small class="text-muted">
                    Stok hanya dapat berubah melalui transaksi barang masuk dan keluar.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
