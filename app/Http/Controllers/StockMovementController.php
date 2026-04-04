<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with(['product', 'user'])->latest()->paginate(15);
        $products = Product::where('is_active', true)->get();
        return view('stock.index', compact('movements', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out,adjustment',
            'quantity'   => 'required|integer|min:1',
            'notes'      => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $stockBefore = $product->stock;

        if ($request->type === 'in') {
            $stockAfter = $stockBefore + $request->quantity;
        } elseif ($request->type === 'out') {
            if ($request->quantity > $stockBefore) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi!');
            }
            $stockAfter = $stockBefore - $request->quantity;
        } else {
            $stockAfter = $request->quantity;
        }

        StockMovement::create([
            'product_id'   => $request->product_id,
            'user_id'      => auth()->id(),
            'type'         => $request->type,
            'quantity'     => $request->quantity,
            'stock_before' => $stockBefore,
            'stock_after'  => $stockAfter,
            'reference'    => $request->reference,
            'notes'        => $request->notes,
        ]);

        $product->update(['stock' => $stockAfter]);

        return redirect()->route('stock.index')->with('success', 'Stok berhasil diupdate!');
    }

    public function create() {}
    public function show(StockMovement $stockMovement) {}
    public function edit(StockMovement $stockMovement) {}
    public function update(Request $request, StockMovement $stockMovement) {}
    public function destroy(StockMovement $stockMovement) {}
}