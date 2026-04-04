<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with(['supplier', 'user'])->latest()->paginate(10);
        return view('purchase-orders.index', compact('orders'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        return view('purchase-orders.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'order_date'    => 'required|date',
            'expected_date' => 'nullable|date',
            'notes'         => 'nullable|string',
            'products'      => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity'   => 'required|integer|min:1',
            'products.*.buy_price'  => 'required|numeric|min:0',
        ]);

        $totalAmount = 0;
        foreach ($request->products as $item) {
            $totalAmount += $item['quantity'] * $item['buy_price'];
        }

        $po = PurchaseOrder::create([
            'po_number'     => PurchaseOrder::generatePoNumber(),
            'supplier_id'   => $request->supplier_id,
            'user_id'       => auth()->id(),
            'status'        => 'ordered',
            'total_amount'  => $totalAmount,
            'order_date'    => $request->order_date,
            'expected_date' => $request->expected_date,
            'notes'         => $request->notes,
        ]);

        foreach ($request->products as $item) {
            PurchaseOrderItem::create([
                'purchase_order_id' => $po->id,
                'product_id'        => $item['product_id'],
                'quantity'          => $item['quantity'],
                'buy_price'         => $item['buy_price'],
                'subtotal'          => $item['quantity'] * $item['buy_price'],
            ]);
        }

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil dibuat!');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'user', 'items.product']);
        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    public function receive(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'ordered') {
            return redirect()->back()->with('error', 'PO ini tidak bisa diterima!');
        }

        foreach ($purchaseOrder->items as $item) {
            $product = $item->product;
            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $item->quantity;

            StockMovement::create([
                'product_id'   => $product->id,
                'user_id'      => auth()->id(),
                'type'         => 'in',
                'quantity'     => $item->quantity,
                'stock_before' => $stockBefore,
                'stock_after'  => $stockAfter,
                'reference'    => $purchaseOrder->po_number,
                'notes'        => 'Penerimaan PO: ' . $purchaseOrder->po_number,
            ]);

            $product->update(['stock' => $stockAfter]);
        }

        $purchaseOrder->update([
            'status'        => 'received',
            'received_date' => now(),
        ]);

        return redirect()->route('purchase-orders.index')->with('success', 'PO berhasil diterima & stok diupdate!');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return redirect()->back()->with('error', 'PO yang sudah diterima tidak bisa dihapus!');
        }
        $purchaseOrder->delete();
        return redirect()->route('purchase-orders.index')->with('success', 'PO berhasil dihapus!');
    }

    public function edit(PurchaseOrder $purchaseOrder) {}
    public function update(Request $request, PurchaseOrder $purchaseOrder) {}
}