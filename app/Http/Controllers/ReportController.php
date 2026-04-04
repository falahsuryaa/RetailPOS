<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Exports\TransactionExport;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $start = $startDate . ' 00:00:00';
        $end   = $endDate . ' 23:59:59';

        // 🔹 Summary
        $summary = Transaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->selectRaw('
                COUNT(*) as total_transaksi,
                COALESCE(SUM(total), 0) as total_pendapatan,
                COALESCE(SUM(discount), 0) as total_diskon
            ')
            ->first();

        // 🔹 Total Item
        $totalItem = TransactionItem::whereHas('transaction', function ($q) use ($start, $end) {
                $q->whereBetween('created_at', [$start, $end])
                  ->where('status', 'completed');
            })
            ->sum('quantity');

        // 🔹 Metode Pembayaran
        $metodeBayar = Transaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->selectRaw('
                payment_method,
                COUNT(*) as jumlah,
                COALESCE(SUM(total), 0) as total
            ')
            ->groupBy('payment_method')
            ->get();

        // 🔹 Produk Terlaris
        $produkTerlaris = TransactionItem::whereHas('transaction', function ($q) use ($start, $end) {
                $q->whereBetween('created_at', [$start, $end])
                  ->where('status', 'completed');
            })
            ->selectRaw('
                product_name,
                SUM(quantity) as total_qty,
                COALESCE(SUM(subtotal), 0) as total_revenue
            ')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // 🔥 FIXED: Transaksi Harian (ANTI ERROR GROUP BY)
        $transaksiHarian = Transaction::from('transactions as t')
            ->leftJoin('transaction_items as ti', 'ti.transaction_id', '=', 't.id')
            ->whereBetween('t.created_at', [$start, $end])
            ->where('t.status', 'completed')
            ->selectRaw('
                DATE(t.created_at) as tanggal,
                COUNT(DISTINCT t.id) as jumlah,
                COALESCE(SUM(t.discount), 0) as diskon,
                COALESCE(SUM(t.total), 0) as pendapatan,
                COALESCE(SUM(ti.quantity), 0) as total_item
            ')
            ->groupByRaw('DATE(t.created_at)')
            ->orderByDesc('tanggal')
            ->get();

        return view('reports.index', [
            'startDate'       => $startDate,
            'endDate'         => $endDate,
            'totalTransaksi'  => $summary->total_transaksi ?? 0,
            'totalPendapatan' => $summary->total_pendapatan ?? 0,
            'totalDiskon'     => $summary->total_diskon ?? 0,
            'totalItem'       => $totalItem ?? 0,
            'metodeBayar'     => $metodeBayar,
            'produkTerlaris'  => $produkTerlaris,
            'transaksiHarian' => $transaksiHarian,
        ]);
    }

    // 🔹 Export Excel
    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $filename = 'laporan-transaksi-' . $startDate . '-sd-' . $endDate . '.xlsx';

        return Excel::download(new TransactionExport($startDate, $endDate), $filename);
    }

    // 🔹 Export PDF
    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $start = $startDate . ' 00:00:00';
        $end   = $endDate . ' 23:59:59';

        $transactions = Transaction::with(['user', 'items'])
            ->whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->latest()
            ->get();

        $summary = Transaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->selectRaw('
                COUNT(*) as total_transaksi,
                COALESCE(SUM(total), 0) as total_pendapatan,
                COALESCE(SUM(discount), 0) as total_diskon
            ')
            ->first();

        $pdf = Pdf::loadView('reports.pdf', [
            'transactions' => $transactions,
            'summary'      => $summary,
            'startDate'    => $startDate,
            'endDate'      => $endDate,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-transaksi-' . $startDate . '-sd-' . $endDate . '.pdf');
    }
}