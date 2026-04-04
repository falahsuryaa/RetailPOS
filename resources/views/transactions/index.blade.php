@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('subtitle')
Total {{ $transactions->total() }} transaksi
@endsection

@section('header-actions')
<a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Transaksi Baru</a>
@endsection

@section('content')

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Kasir</th>
                <th>Items</th>
                <th>Subtotal</th>
                <th>Diskon</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td style="font-weight:600; color:var(--accent2);">{{ $transaction->invoice_number }}</td>
                <td style="font-size:13px;">{{ $transaction->user->name }}</td>
                <td><span class="badge badge-accent">{{ $transaction->items->count() }} item</span></td>
                <td style="font-size:13px;">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                <td style="font-size:13px; color:var(--danger);">
                    @if($transaction->discount > 0)
                        -Rp {{ number_format($transaction->discount, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td style="font-weight:600; color:var(--success);">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                <td style="font-size:12px;">
                    @if($transaction->payment_method === 'cash')
                        💵 Tunai
                    @elseif($transaction->payment_method === 'qris')
                        📱 QRIS
                    @else
                        🏦 Transfer
                    @endif
                </td>
                <td>
                    @if($transaction->status === 'completed')
                        <span class="badge badge-success">Selesai</span>
                    @elseif($transaction->status === 'pending')
                        <span class="badge badge-warning">Pending</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                </td>
                <td style="font-size:12px; color:var(--muted);">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                <td>
                    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-ghost" style="padding:6px 12px; font-size:12px;">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align:center; color:var(--musted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">🧾</div>
                    Belum ada transaksi.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($transactions->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:flex-end;">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

@endsection