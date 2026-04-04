@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('subtitle')
Tambah produk baru ke inventaris
@endsection

@section('header-actions')
<a href="{{ route('products.index') }}" class="btn btn-ghost">← Kembali</a>
@endsection

@section('content')
<div style="max-width:800px;">
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="card" style="margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">Informasi Produk</div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama Produk *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Kategori *</label>
                    <select name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" placeholder="Contoh: PRD-001" required>
                    @error('sku') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode') }}" placeholder="Scan atau input manual">
                    @error('barcode') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top:16px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Deskripsi</label>
                <textarea name="description" rows="3" style="resize:vertical;">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="card" style="margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">Harga & Stok</div>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:16px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Harga Beli *</label>
                    <input type="number" name="buy_price" value="{{ old('buy_price', 0) }}" min="0" required>
                    @error('buy_price') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Harga Jual *</label>
                    <input type="number" name="sell_price" value="{{ old('sell_price', 0) }}" min="0" required>
                    @error('sell_price') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Stok Awal *</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
                    @error('stock') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Stok Minimum *</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}" min="0" required>
                    @error('min_stock') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Satuan *</label>
                    <select name="unit" required>
                        <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="lusin" {{ old('unit') == 'lusin' ? 'selected' : '' }}>Lusin</option>
                        <option value="karton" {{ old('unit') == 'karton' ? 'selected' : '' }}>Karton</option>
                        <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kg</option>
                        <option value="liter" {{ old('unit') == 'liter' ? 'selected' : '' }}>Liter</option>
                        <option value="meter" {{ old('unit') == 'meter' ? 'selected' : '' }}>Meter</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Status</label>
                    <select name="is_active">
                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">Foto Produk</div>
            <input type="file" name="image" accept="image/*">
        </div>

        <div style="display:flex; gap:12px;">
            <button type="submit" class="btn btn-primary">💾 Simpan Produk</button>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Batal</a>
        </div>

    </form>
</div>
@endsection