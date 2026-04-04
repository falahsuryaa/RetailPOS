@extends('layouts.app')

@section('title', 'Purchase Order')

@section('subtitle')
Manajemen pembelian ke supplier
@endsection

@section('header-actions')
<a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">+ Buat PO</a>
@endsection

@section('content')

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No. PO</th>
                <th>Supplier</th>
                <th>Tgl Order</th>
                <th>Tgl Ekspektasi</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td style="font-weight:600; color:var(--accent2);">{{ $order->po_number }}</td>
                <td>{{ $order->supplier->name }}</td>
                <td style="font-size:13px;">{{ $order->order_date->format('d M Y') }}</td>
                <td style="font-size:13px; color:var(--muted);">{{ $order->expected_date ? $order->expected_date->format('d M Y') : '-' }}</td>
                <td style="font-weight:600;">{{ $order->formatted_total }}</td>
                <td>
                    @if($order->status === 'draft')
                        <span class="badge badge-warning">Draft</span>
                    @elseif($order->status === 'ordered')
                        <span class="badge badge-accent">Ordered</span>
                    @elseif($order->status === 'received')
                        <span class="badge badge-success">Diterima</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('purchase-orders.show', $order) }}" class="btn btn-ghost" style="padding:6px 12px; font-size:12px;">Detail</a>
                        @if($order->status === 'ordered')
                        <form method="POST" action="{{ route('purchase-orders.receive', $order) }}" onsubmit="return confirm('Konfirmasi penerimaan PO ini? Stok akan otomatis diupdate.')">
                            @csrf
                            <button type="submit" class="btn" style="padding:6px 12px; font-size:12px; background:rgba(34,197,94,0.1); color:var(--success); border:1px solid rgba(34,197,94,0.3);">✅ Terima</button>
                        </form>
                        @endif
                        @if($order->status !== 'received')
                        <form method="POST" action="{{ route('purchase-orders.destroy', $order) }}" onsubmit="return confirm('Hapus PO ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="padding:6px 12px; font-size:12px; background:rgba(239,68,68,0.1); color:var(--danger); border:1px solid rgba(239,68,68,0.3);">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:var(--muted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">📋</div>
                    Belum ada Purchase Order.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($orders->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:flex-end;">
        {{ $orders->links() }}
    </div>
    @endif
</div>

@endsection