@extends('layouts.app')

@section('title', 'Stok & Gudang')

@section('subtitle')
Riwayat mutasi stok produk
@endsection

@section('header-actions')
<button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn btn-primary">+ Input Stok</button>
@endsection

@section('content')

{{-- Summary Cards --}}
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px;">
    <div class="card" style="border-top:3px solid var(--success);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase;">Stok Masuk Hari Ini</div>
        <div class="font-display" style="font-size:28px; font-weight:700; color:var(--success); margin:8px 0;">
            {{ $movements->where('type','in')->where('created_at', '>=', today())->sum('quantity') }}
        </div>
        <span class="badge badge-success">📦 Unit Masuk</span>
    </div>
    <div class="card" style="border-top:3px solid var(--danger);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase;">Stok Keluar Hari Ini</div>
        <div class="font-display" style="font-size:28px; font-weight:700; color:var(--danger); margin:8px 0;">
            {{ $movements->where('type','out')->where('created_at', '>=', today())->sum('quantity') }}
        </div>
        <span class="badge badge-danger">📤 Unit Keluar</span>
    </div>
    <div class="card" style="border-top:3px solid var(--warning);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase;">Produk Stok Menipis</div>
        <div class="font-display" style="font-size:28px; font-weight:700; color:var(--warning); margin:8px 0;">
            {{ \App\Models\Product::whereColumn('stock','<=','min_stock')->count() }}
        </div>
        <span class="badge badge-warning">⚠️ Perlu Restock</span>
    </div>
</div>

{{-- Tabel Riwayat --}}
<div class="card">
    <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">Riwayat Mutasi Stok</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Qty</th>
                <th>Stok Sebelum</th>
                <th>Stok Sesudah</th>
                <th>Referensi</th>
                <th>Oleh</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $movement)
            <tr>
                <td style="font-size:12px; color:var(--muted);">{{ $movement->created_at->format('d M Y H:i') }}</td>
                <td style="font-weight:600;">{{ $movement->product->name }}</td>
                <td>
                    @if($movement->type === 'in')
                        <span class="badge badge-success">📦 Masuk</span>
                    @elseif($movement->type === 'out')
                        <span class="badge badge-danger">📤 Keluar</span>
                    @else
                        <span class="badge badge-warning">🔄 Adjustment</span>
                    @endif
                </td>
                <td style="font-weight:600;">{{ $movement->quantity }}</td>
                <td style="color:var(--muted);">{{ $movement->stock_before }}</td>
                <td style="font-weight:600; color:var(--accent2);">{{ $movement->stock_after }}</td>
                <td style="font-size:12px; color:var(--muted);">{{ $movement->reference ?? '-' }}</td>
                <td style="font-size:12px;">{{ $movement->user->name }}</td>
                <td style="font-size:12px; color:var(--muted);">{{ $movement->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center; color:var(--muted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">📋</div>
                    Belum ada mutasi stok
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($movements->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:flex-end;">
        {{ $movements->links() }}
    </div>
    @endif
</div>

{{-- Modal Input Stok --}}
<div id="modalTambah" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:999; align-items:center; justify-content:center;">
    <div class="card" style="width:480px; border-radius:20px;">
        <div class="font-display" style="font-size:16px; font-weight:700; margin-bottom:20px;">📦 Input Mutasi Stok</div>
        <form method="POST" action="{{ route('stock.store') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Produk *</label>
                <select name="product_id" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (Stok: {{ $product->stock }})</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Tipe *</label>
                <select name="type" required>
                    <option value="in">📦 Stok Masuk</option>
                    <option value="out">📤 Stok Keluar</option>
                    <option value="adjustment">🔄 Adjustment</option>
                </select>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Jumlah *</label>
                <input type="number" name="quantity" min="1" required>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Referensi</label>
                <input type="text" name="reference" placeholder="No. PO, No. Invoice, dll">
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Catatan</label>
                <textarea name="notes" rows="2" style="resize:vertical;"></textarea>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalTambah').style.display='none'" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection