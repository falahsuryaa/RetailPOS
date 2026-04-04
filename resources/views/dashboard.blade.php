@extends('layouts.app')

@section('title', 'Dashboard')

@section('subtitle')
Selamat datang kembali, {{ auth()->user()->name }}!
@endsection

@section('content')

{{-- Stats Cards --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px;">

    <div class="card" style="border-top:3px solid var(--accent);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Total Produk</div>
        <div class="font-display" style="font-size:32px; font-weight:700; color:var(--text); margin:8px 0;">{{ $totalProduk }}</div>
        <span class="badge badge-accent">📦 Aktif</span>
    </div>

    <div class="card" style="border-top:3px solid var(--success);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Transaksi Hari Ini</div>
        <div class="font-display" style="font-size:32px; font-weight:700; color:var(--text); margin:8px 0;">{{ $transaksiHariIni }}</div>
        <span class="badge badge-success">🧾 Transaksi</span>
    </div>

    <div class="card" style="border-top:3px solid var(--warning);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Pendapatan Hari Ini</div>
        <div class="font-display" style="font-size:32px; font-weight:700; color:var(--text); margin:8px 0;">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
        <span class="badge badge-warning">💰 Revenue</span>
    </div>

    <div class="card" style="border-top:3px solid var(--danger);">
        <div style="font-size:12px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Stok Menipis</div>
        <div class="font-display" style="font-size:32px; font-weight:700; color:var(--danger); margin:8px 0;">{{ $stokMenipis }}</div>
        <span class="badge badge-danger">⚠️ Perlu Restock</span>
    </div>

</div>

{{-- Grafik --}}
<div class="card" style="margin-bottom:24px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div class="font-display" style="font-size:15px; font-weight:700;">📈 Pendapatan 7 Hari Terakhir</div>
        <span class="badge badge-accent">{{ now()->subDays(6)->format('d M') }} — {{ now()->format('d M Y') }}</span>
    </div>
    <canvas id="revenueChart" style="max-height:260px;"></canvas>
</div>

{{-- Row 2 --}}
<div style="display:grid; grid-template-columns:1.5fr 1fr; gap:16px; margin-bottom:24px;">

    {{-- Transaksi Terbaru --}}
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700;">🧾 Transaksi Terbaru</div>
            <a href="{{ route('transactions.index') }}" style="font-size:13px; color:var(--accent2); text-decoration:none;">Lihat semua →</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $trx)
                <tr>
                    <td>
                        <a href="{{ route('transactions.show', $trx) }}" style="color:var(--accent2); text-decoration:none; font-weight:600;">{{ $trx->invoice_number }}</a>
                    </td>
                    <td style="font-size:13px;">{{ $trx->user->name }}</td>
                    <td style="font-weight:600; color:var(--success);">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                    <td style="font-size:12px; color:var(--muted);">{{ $trx->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:var(--muted); padding:24px;">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Produk Terlaris --}}
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <div class="font-display" style="font-size:15px; font-weight:700;">🏆 Produk Terlaris</div>
        </div>
        @forelse($produkTerlaris as $i => $item)
        <div style="display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px solid var(--border);">
            <div style="width:28px; height:28px; border-radius:8px; background:rgba(99,102,241,0.15); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; color:var(--accent2);">
                {{ $i + 1 }}
            </div>
            <div style="flex:1; min-width:0;">
                <div style="font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $item->product_name }}</div>
                <div style="font-size:11px; color:var(--muted);">{{ $item->total_qty }} terjual</div>
            </div>
            <div style="font-size:13px; font-weight:600; color:var(--success);">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</div>
        </div>
        @empty
        <div style="text-align:center; color:var(--muted); padding:24px; font-size:14px;">Belum ada data</div>
        @endforelse
    </div>

</div>

{{-- Row 3 --}}
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <div class="font-display" style="font-size:15px; font-weight:700;">⚠️ Produk Stok Menipis</div>
        <a href="{{ route('products.index') }}" style="font-size:13px; color:var(--accent2); text-decoration:none;">Kelola produk →</a>
    </div>
    @if($produkMenipis->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Stok Saat Ini</th>
                <th>Stok Minimum</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produkMenipis as $produk)
            <tr>
                <td style="font-weight:600;">{{ $produk->name }}</td>
                <td><span class="badge badge-accent">{{ $produk->category->name }}</span></td>
                <td><span class="badge badge-danger">{{ $produk->stock }} {{ $produk->unit }}</span></td>
                <td style="color:var(--muted);">{{ $produk->min_stock }} {{ $produk->unit }}</td>
                <td>
                    @if($produk->stock == 0)
                        <span class="badge badge-danger">Habis</span>
                    @else
                        <span class="badge badge-warning">Menipis</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="text-align:center; color:var(--muted); padding:32px; font-size:14px;">
        Semua stok aman 👍
    </div>
    @endif
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($grafikLabel),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: @json($grafikData),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99,102,241,0.1)',
            borderWidth: 2.5,
            pointBackgroundColor: '#6366f1',
            pointRadius: 5,
            pointHoverRadius: 7,
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return 'Rp ' + parseInt(ctx.raw).toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            x: {
                grid: { color: '#2e3248' },
                ticks: { color: '#64748b' }
            },
            y: {
                grid: { color: '#2e3248' },
                ticks: {
                    color: '#64748b',
                    callback: function(val) {
                        return 'Rp ' + parseInt(val).toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>

@endsection