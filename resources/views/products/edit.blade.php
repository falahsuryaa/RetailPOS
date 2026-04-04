@extends('layouts.app')

@section('title', 'Edit Produk')
@section('subtitle')
Edit data produk: {{ $product->name }}
@endsection

@section('header-actions')
<a href="{{ route('products.index') }}" class="btn btn-ghost">← Kembali</a>
@endsection

@section('content')
<div style="max-width:800px;">
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card" style="margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">Informasi Produk</div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Nama Produk *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
                    @error('name') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Kategori *</label>
                    <select name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required>
                    @error('sku') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}">
                    @error('barcode') <div style="color:var(--danger); font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top:16px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Deskripsi</label>
                <textarea name="description" rows="3" style="resize:vertical;">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="card" style="margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">Harga & Stok</div>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:16px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Harga Beli *</label>
                    <input type="number" name="buy_price" value="{{ old('buy_price', $product->buy_price) }}" min="0" required>
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Harga Jual *</label>
                    <input type="number" name="sell_price" value="{{ old('sell_price', $product->sell_price) }}" min="0" required>
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Stok *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Stok Minimum *</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" min="0" required>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px;">
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Satuan *</label>
                    <select name="unit" required>
                        @foreach(['pcs','lusin','karton','kg','liter','meter'] as $u)
                            <option value="{{ $u }}" {{ old('unit', $product->unit) == $u ? 'selected' : '' }}>{{ ucfirst($u) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Status</label>
                    <select name="is_active">
                        <option value="1" {{ old('is_active', $product->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $product->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">Foto Produk</div>
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" style="height:80px; border-radius:8px; margin-bottom:12px;">
            @endif
            <input type="file" name="image" accept="image/*">
        </div>

        <div style="display:flex; gap:12px;">
            <button type="submit" class="btn btn-primary">💾 Update Produk</button>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Batal</a>
        </div>

    </form>
</div>
@endsection