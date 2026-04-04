@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('subtitle')
Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
@endsection

@section('content')

{{-- Filter Tanggal --}}
<div class="card" style="margin-bottom:24px;">
    <form method="GET" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
        <div>
            <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" style="max-width:180px;">
        </div>
        <div>
            <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" style="max-width:180px;">
        </div>
        <button type="submit" class="btn btn-primary">🔍 Filter</button>
        <a href="{{ route('reports.index') }}" class="btn btn-ghost">Reset</a>
        <div style="margin-left:auto; display:flex; gap:8px;">
            <a href="{{ route('reports.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="btn btn-ghost" style="color:var(--success); border-color:rgba(34,197,94,0.3);">
                📊 Export Excel
            </a>
            <a href="{{ route('reports.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="btn btn-ghost" style="color:var(--danger); border-color:rgba(239,68,68,0.3);">
                📄 Export PDF
            </a>
        </div>
    </form>
</div>

{{-- Summary Cards --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px;">

    <div class="card" style="border-top:3px solid var(--accent);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Total Transaksi</div>
        <div class="font-display" style="font-size:32px; font-weight:700; color:var(--text); margin:8px 0;">{{ $totalTransaksi }}</div>
        <span class="badge badge-accent">🧾 Checkout</span>
    </div>

    <div class="card" style="border-top:3px solid var(--success);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Total Pendapatan</div>
        <div class="font-display" style="font-size:24px; font-weight:700; color:var(--success); margin:8px 0;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        <span class="badge badge-success">💰 Revenue</span>
    </div>

    <div class="card" style="border-top:3px solid var(--danger);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Total Diskon</div>
        <div class="font-display" style="font-size:24px; font-weight:700; color:var(--danger); margin:8px 0;">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div>
        <span class="badge badge-danger">🏷️ Diskon</span>
    </div>

    <div class="card" style="border-top:3px solid var(--warning);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Total Item Terjual</div>
        <div class="font-display" style="font-size:32px; font-weight:700; color:var(--warning); margin:8px 0;">{{ $totalItem }}</div>
        <span class="badge badge-warning">📦 Item</span>
    </div>

</div>

{{-- Row 2: Metode Bayar + Produk Terlaris --}}
<div style="display:grid; grid-template-columns:1fr 1.5fr; gap:16px; margin-bottom:24px;">

    {{-- Metode Pembayaran --}}
    <div class="card">
        <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">💳 Metode Pembayaran</div>
        @forelse($metodeBayar as $metode)
        <div style="display:flex; align-items:center; gap:12px; padding:12px 0; border-bottom:1px solid var(--border);">
            <div style="width:40px; height:40px; border-radius:10px; background:var(--surface2); display:flex; align-items:center; justify-content:center; font-size:18px;">
                @if($metode->payment_method === 'cash') 💵
                @elseif($metode->payment_method === 'qris') 📱
                @else 🏦
                @endif
            </div>
            <div style="flex:1;">
                <div style="font-weight:600; text-transform:capitalize;">{{ $metode->payment_method }}</div>
                <div style="font-size:12px; color:var(--muted);">{{ $metode->jumlah }} transaksi</div>
            </div>
            <div style="font-weight:700; color:var(--success); font-size:14px;">Rp {{ number_format($metode->total, 0, ',', '.') }}</div>
        </div>
        @empty
        <div style="text-align:center; color:var(--muted); padding:32px; font-size:14px;">Belum ada data</div>
        @endforelse
    </div>

    {{-- Produk Terlaris --}}
    <div class="card">
        <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:16px;">🏆 Produk Terlaris</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Qty Terjual</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produkTerlaris as $i => $item)
                <tr>
                    <td>
                        <div style="width:28px; height:28px; border-radius:8px; background:rgba(99,102,241,0.15); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; color:var(--accent2);">
                            {{ $i + 1 }}
                        </div>
                    </td>
                    <td style="font-weight:600;">{{ $item->product_name }}</td>
                    <td><span class="badge badge-accent">{{ $item->total_qty }} item</span></td>
                    <td style="font-weight:700; color:var(--success);">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:var(--muted); padding:32px;">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- Rekap Harian --}}
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <div class="font-display" style="font-size:15px; font-weight:700;">📅 Rekap Harian</div>
        <span class="badge badge-accent">{{ count($transaksiHarian) }} hari</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jumlah Transaksi</th>
                <th>Total Item Terjual</th>
                <th>Total Diskon</th>
                <th>Total Pendapatan</th>
                <th>Rata-rata / Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksiHarian as $hari)
            <tr>
                <td style="font-weight:600;">{{ \Carbon\Carbon::parse($hari->tanggal)->format('d M Y') }}</td>
                <td><span class="badge badge-accent">{{ $hari->jumlah }} transaksi</span></td>
                <td><span class="badge badge-warning">{{ $hari->total_item ?? 0 }} item</span></td>
                <td style="color:var(--danger);">
                    @if($hari->diskon > 0)
                        -Rp {{ number_format($hari->diskon, 0, ',', '.') }}
                    @else -
                    @endif
                </td>
                <td style="font-weight:700; color:var(--success);">Rp {{ number_format($hari->pendapatan, 0, ',', '.') }}</td>
                <td style="color:var(--muted); font-size:13px;">
                    @php $avg = $hari->jumlah > 0 ? $hari->pendapatan / $hari->jumlah : 0; @endphp
                    Rp {{ number_format($avg, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:var(--muted); padding:48px;">
                    <div style="font-size:32px; margin-bottom:8px;">📊</div>
                    Tidak ada transaksi di periode ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($transaksiHarian->count() > 0)
    <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border); display:flex; justify-content:flex-end; gap:32px;">
        <div style="text-align:right;">
            <div style="font-size:12px; color:var(--muted);">Total Item</div>
            <div class="font-display" style="font-size:18px; font-weight:700; color:var(--warning);">{{ $totalItem }} item</div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:12px; color:var(--muted);">Total Keseluruhan</div>
            <div class="font-display" style="font-size:20px; font-weight:700; color:var(--success);">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>
    @endif
</div>

@endsection