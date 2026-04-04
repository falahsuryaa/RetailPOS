@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('subtitle')
Total {{ $products->total() }} produk terdaftar
@endsection

@section('header-actions')
<a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
@endsection

@section('content')

{{-- Filter & Search --}}
<div class="card" style="margin-bottom:16px;">
    <form method="GET" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <input type="text" name="search" placeholder="🔍 Cari produk, SKU, barcode..." value="{{ request('search') }}" style="max-width:280px;">
        <select name="category_id" style="max-width:200px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost">Cari</button>
        @if(request('search') || request('category_id'))
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>SKU / Barcode</th>
                <th>Kategori</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div style="font-weight:600; color:var(--text);">{{ $product->name }}</div>
                    <div style="font-size:12px; color:var(--muted);">{{ $product->unit }}</div>
                </td>
                <td>
                    <div style="font-size:13px;">{{ $product->sku }}</div>
                    @if($product->barcode)
                    <div style="font-size:11px; color:var(--muted);">{{ $product->barcode }}</div>
                    @endif
                </td>
                <td>
                    <span class="badge badge-accent">{{ $product->category->name }}</span>
                </td>
                <td style="font-size:13px;">{{ $product->formatted_buy_price }}</td>
                <td style="font-size:13px; font-weight:600; color:var(--success);">{{ $product->formatted_sell_price }}</td>
                <td>
                    @if($product->isLowStock())
                        <span class="badge badge-danger">⚠️ {{ $product->stock }}</span>
                    @else
                        <span class="badge badge-success">{{ $product->stock }}</span>
                    @endif
                </td>
                <td>
                    @if($product->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-ghost" style="padding:6px 12px; font-size:12px;">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="padding:6px 12px; font-size:12px; background:rgba(239,68,68,0.1); color:var(--danger); border:1px solid rgba(239,68,68,0.3);">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center; color:var(--muted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">📦</div>
                    Belum ada produk. <a href="{{ route('products.create') }}" style="color:var(--accent2);">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($products->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:flex-end;">
        {{ $products->links() }}
    </div>
    @endif
</div>

@endsection