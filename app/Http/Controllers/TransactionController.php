<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'items'])
            ->latest()
            ->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->get();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,qris,transfer',
            'paid_amount'    => 'required|numeric|min:0',
            'discount'       => 'nullable|numeric|min:0',
        ]);

        // Hitung subtotal
        $subtotal = 0;
        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($item['quantity'] > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok {$product->name} tidak mencukupi! Sisa: {$product->stock}"
                ], 422);
            }
            $subtotal += $product->sell_price * $item['quantity'];
        }

        $discount = $request->discount ?? 0;
        $total = $subtotal - $discount;
        $paidAmount = $request->paid_amount;
        $changeAmount = $paidAmount - $total;

        if ($changeAmount < 0) {
            return response()->json([
                'success' => false,
                'message' => 'Uang bayar kurang!'
            ], 422);
        }

        // Buat transaksi
        $transaction = Transaction::create([
            'invoice_number' => Transaction::generateInvoiceNumber(),
            'user_id'        => auth()->id(),
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'total'          => $total,
            'paid_amount'    => $paidAmount,
            'change_amount'  => $changeAmount,
            'payment_method' => $request->payment_method,
            'status'         => 'completed',
            'notes'          => $request->notes,
        ]);

        // Simpan item & kurangi stok
        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);
            $stockBefore = $product->stock;
            $stockAfter = $stockBefore - $item['quantity'];

            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $product->id,
                'product_name'   => $product->name,
                'price'          => $product->sell_price,
                'quantity'       => $item['quantity'],
                'subtotal'       => $product->sell_price * $item['quantity'],
            ]);

            StockMovement::create([
                'product_id'   => $product->id,
                'user_id'      => auth()->id(),
                'type'         => 'out',
                'quantity'     => $item['quantity'],
                'stock_before' => $stockBefore,
                'stock_after'  => $stockAfter,
                'reference'    => $transaction->invoice_number,
                'notes'        => 'Penjualan: ' . $transaction->invoice_number,
            ]);

            $product->update(['stock' => $stockAfter]);
        }

        return response()->json([
            'success'        => true,
            'invoice_number' => $transaction->invoice_number,
            'transaction_id' => $transaction->id,
            'change_amount'  => $changeAmount,
        ]);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'items.product']);
        return view('transactions.show', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->status === 'completed') {
            return redirect()->back()->with('error', 'Transaksi selesai tidak bisa dihapus!');
        }
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus!');
    }

    public function searchProduct(Request $request)
    {
        $query = $request->get('q');
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('barcode', $query)
                  ->orWhere('sku', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'sell_price', 'stock', 'barcode', 'sku']);

        return response()->json($products);
    }

    public function edit(Transaction $transaction) {}
    public function update(Request $request, Transaction $transaction) {}
}