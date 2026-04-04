<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Import Semua Controller
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController; // Penting!
use App\Http\Controllers\UserController;   // Penting!

/*
|--------------------------------------------------------------------------
| Public & Guest Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

Route::get('reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
Route::get('reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');

    // --- Dashboard ---
    Route::get('/dashboard', function () {
        $totalProduk = \App\Models\Product::count();
        $transaksiHariIni = \App\Models\Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();
        $pendapatanHariIni = \App\Models\Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total');
        $stokMenipis = \App\Models\Product::whereColumn('stock', '<=', 'min_stock')->count();

        // Grafik 7 hari terakhir
        $grafikData = [];
        $grafikLabel = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $grafikLabel[] = $date->format('d M');
            $grafikData[] = \App\Models\Transaction::whereDate('created_at', $date->format('Y-m-d'))
                ->where('status', 'completed')
                ->sum('total');
        }

        $transaksiTerbaru = \App\Models\Transaction::with('user')->latest()->limit(5)->get();
        $produkMenipis = \App\Models\Product::whereColumn('stock', '<=', 'min_stock')->with('category')->limit(5)->get();
        
        $produkTerlaris = \App\Models\TransactionItem::select('product_name', 
                DB::raw('SUM(quantity) as total_qty'), 
                DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProduk', 'transaksiHariIni', 'pendapatanHariIni', 'stokMenipis',
            'grafikLabel', 'grafikData', 'transaksiTerbaru', 'produkMenipis', 'produkTerlaris'
        ));
    })->name('dashboard');

    // --- User Management (Superadmin Only) ---
    Route::resource('users', UserController::class)->middleware('role:superadmin');

    // --- Reports ---
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // --- Profile ---
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // --- Inventory & Master Data ---
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('stock', StockMovementController::class);

    // --- Purchase Orders ---
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::post('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])
        ->name('purchase-orders.receive');

    // --- Transactions ---
    Route::resource('transactions', TransactionController::class);
    Route::get('api/products/search', [TransactionController::class, 'searchProduct'])
        ->name('products.search');

});

require __DIR__.'/auth.php';