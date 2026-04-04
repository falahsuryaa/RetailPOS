<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        h1 { font-size: 20px; margin-bottom: 4px; color: #1f2937; }
        .subtitle { color: #666; font-size: 11px; margin-bottom: 20px; }
        .summary-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .summary-table td { padding: 10px 16px; }
        .summary-box { background: #f3f4f6; border-radius: 8px; }
        .summary-label { font-size: 10px; color: #666; text-transform: uppercase; letter-spacing: 0.05em; }
        .summary-value { font-size: 18px; font-weight: bold; color: #1f2937; margin-top: 4px; }
        .summary-value.green { color: #16a34a; }
        .summary-value.red { color: #dc2626; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        thead th { background: #6366f1; color: white; padding: 8px 10px; font-size: 11px; text-align: left; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; font-size: 11px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .badge-cash { background: #dcfce7; color: #166534; }
        .badge-qris { background: #dbeafe; color: #1e40af; }
        .badge-transfer { background: #fef3c7; color: #92400e; }
        .footer { margin-top: 24px; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #e5e7eb; padding-top: 12px; }
        .total-row { background: #f0fdf4 !important; font-weight: bold; }
        .total-row td { border-top: 2px solid #16a34a; color: #16a34a; }
    </style>
</head>
<body>

@php
    // 🔥 fallback kalau controller lupa kirim
    $printedAt = $printedAt ?? \Carbon\Carbon::now('Asia/Jakarta');
@endphp

{{-- Header --}}
<h1>Laporan Transaksi RetailPOS</h1>
<div class="subtitle">
    Periode: 
    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — 
    {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
    &nbsp;&nbsp;|&nbsp;&nbsp;
    Dicetak: {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB
</div>

{{-- Summary --}}
<table class="summary-table">
    <tr>
        <td style="width:32%; padding-right:8px;">
            <div class="summary-box" style="padding:12px 16px;">
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ $summary->total_transaksi ?? 0 }}</div>
            </div>
        </td>
        <td style="width:34%; padding-right:8px;">
            <div class="summary-box" style="padding:12px 16px;">
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value green">
                    Rp {{ number_format($summary->total_pendapatan ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </td>
        <td style="width:34%;">
            <div class="summary-box" style="padding:12px 16px;">
                <div class="summary-label">Total Diskon</div>
                <div class="summary-value red">
                    Rp {{ number_format($summary->total_diskon ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </td>
    </tr>
</table>

{{-- Tabel --}}
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>No. Invoice</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th class="text-center">Item</th>
            <th class="text-right">Subtotal</th>
            <th class="text-right">Diskon</th>
            <th class="text-right">Total</th>
            <th class="text-center">Metode</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $i => $trx)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td style="font-weight:bold; color:#6366f1;">{{ $trx->invoice_number }}</td>
            <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $trx->user->name }}</td>
            <td class="text-center">{{ $trx->items->sum('quantity') }}</td>
            <td class="text-right">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
            <td class="text-right" style="color:#dc2626;">
                @if($trx->discount > 0)
                    -Rp {{ number_format($trx->discount, 0, ',', '.') }}
                @else - @endif
            </td>
            <td class="text-right" style="font-weight:bold; color:#16a34a;">
                Rp {{ number_format($trx->total, 0, ',', '.') }}
            </td>
            <td class="text-center">
                <span class="badge badge-{{ $trx->payment_method }}">
                    {{ strtoupper($trx->payment_method) }}
                </span>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center" style="padding:24px; color:#999;">
                Tidak ada transaksi
            </td>
        </tr>
        @endforelse

        @if($transactions->count() > 0)
        <tr class="total-row">
            <td colspan="4">TOTAL</td>
            <td class="text-center">
                {{ $transactions->sum(fn($t) => $t->items->sum('quantity')) }}
            </td>
            <td class="text-right">
                Rp {{ number_format($transactions->sum('subtotal'), 0, ',', '.') }}
            </td>
            <td class="text-right">
                -Rp {{ number_format($transactions->sum('discount'), 0, ',', '.') }}
            </td>
            <td class="text-right">
                Rp {{ number_format($transactions->sum('total'), 0, ',', '.') }}
            </td>
            <td></td>
        </tr>
        @endif
    </tbody>
</table>

{{-- Footer --}}
<div class="footer">
    RetailPOS — Laporan dibuat otomatis pada 
    {{ $printedAt->translatedFormat('d F Y H:i:s') }} WIB
</div>

</body>
</html>