@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('subtitle')
{{ $transaction->invoice_number }}
@endsection

@section('header-actions')
<a href="{{ route('transactions.index') }}" class="btn btn-ghost">← Kembali</a>
@endsection

@section('content')
<div style="max-width:600px; margin:0 auto;">
    <div class="card">

        {{-- Header Struk --}}
        <div style="text-align:center; padding-bottom:20px; border-bottom:1px dashed var(--border); margin-bottom:20px;">
            <div class="font-display" style="font-size:24px; font-weight:700;"><span style="color:var(--accent);">Retail</span>POS</div>
            <div style="color:var(--muted); font-size:13px; margin-top:4px;">Sistem Kasir & Manajemen Toko</div>
            <div style="margin-top:12px; font-size:13px; color:var(--muted);">{{ $transaction->created_at->format('d M Y, H:i') }}</div>
            <div style="font-weight:600; color:var(--accent2);">{{ $transaction->invoice_number }}</div>
        </div>

        {{-- Items --}}
        <div style="margin-bottom:20px;">
            @foreach($transaction->items as $item)
            <div style="display:flex; justify-content:space-between; margin-bottom:10px; font-size:14px;">
                <div>
                    <div style="font-weight:600;">{{ $item->product_name }}</div>
                    <div style="color:var(--muted); font-size:12px;">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <div style="font-weight:600;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
            </div>
            @endforeach
        </div>

        {{-- Summary --}}
        <div style="border-top:1px dashed var(--border); padding-top:16px; margin-bottom:20px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px;">
                <span style="color:var(--muted);">Subtotal</span>
                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaction->discount > 0)
            <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px;">
                <span style="color:var(--muted);">Diskon</span>
                <span style="color:var(--danger);">-Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:16px; font-weight:700;">
                <span>Total</span>
                <span style="color:var(--success);">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px;">
                <span style="color:var(--muted);">Dibayar</span>
                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:14px;">
                <span style="color:var(--muted);">Kembalian</span>
                <span style="color:var(--accent2); font-weight:600;">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Payment & Kasir --}}
        <div style="border-top:1px dashed var(--border); padding-top:16px; text-align:center;">
            <div style="font-size:13px; color:var(--muted); margin-bottom:4px;">
                Metode: 
                @if($transaction->payment_method === 'cash') 💵 Tunai
                @elseif($transaction->payment_method === 'qris') 📱 QRIS
                @else 🏦 Transfer
                @endif
            </div>
            <div style="font-size:13px; color:var(--muted);">Kasir: {{ $transaction->user->name }}</div>
            <div style="margin-top:16px; font-size:13px; color:var(--muted);">Terima kasih telah berbelanja! 🙏</div>
        </div>

    </div>
</div>
@endsection