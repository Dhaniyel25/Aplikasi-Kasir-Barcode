<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImportController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route(auth()->user()->isKasir() ? 'pos.index' : 'dashboard'));

    // ===== Semua peran =====
    Route::get('/akun', [AccountController::class, 'edit'])->name('akun.edit');
    Route::put('/akun', [AccountController::class, 'update'])->name('akun.update');

    Route::get('/kasir', [PosController::class, 'index'])->name('pos.index');
    Route::get('/kasir/produk/{barcode}', [PosController::class, 'lookup'])->name('pos.lookup');
    Route::post('/kasir/bayar', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/kasir/struk/{sale}', [PosController::class, 'receipt'])->name('pos.receipt');

    Route::get('/shift', [\App\Http\Controllers\ShiftController::class, 'index'])->name('shift.index');
    Route::post('/shift/buka', [\App\Http\Controllers\ShiftController::class, 'open'])->name('shift.open');
    Route::get('/shift/tutup', [\App\Http\Controllers\ShiftController::class, 'closeForm'])->name('shift.close');
    Route::post('/shift/tutup', [\App\Http\Controllers\ShiftController::class, 'close'])->name('shift.close.store');
    Route::get('/shift/riwayat', [\App\Http\Controllers\ShiftController::class, 'history'])->name('shift.riwayat');
    Route::get('/shift/{shift}', [\App\Http\Controllers\ShiftController::class, 'show'])->name('shift.show');

    Route::get('/riwayat', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/riwayat/{sale}', [SaleController::class, 'show'])->name('sales.show');

    // ===== Khusus admin =====
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::post('/riwayat/{sale}/batal', [SaleController::class, 'void'])->name('sales.void');
        Route::post('/riwayat/{sale}/retur', [SaleController::class, 'refund'])->name('sales.refund');

        Route::get('/stok/masuk', [PurchaseController::class, 'create'])->name('stok.masuk');
        Route::post('/stok/masuk', [PurchaseController::class, 'store'])->name('stok.masuk.store');
        Route::get('/stok/belanja', [PurchaseController::class, 'index'])->name('stok.riwayat.belanja');
        Route::get('/stok/riwayat', [StockController::class, 'history'])->name('stok.riwayat');
        Route::get('/stok/opname', [StockOpnameController::class, 'index'])->name('stok.opname');
        Route::post('/stok/opname', [StockOpnameController::class, 'store'])->name('stok.opname.store');

        Route::get('produk/cari', [ProductController::class, 'search'])->name('produk.search');
        Route::get('produk/import', [ProductImportController::class, 'form'])->name('produk.import');
        Route::get('produk/template', [ProductImportController::class, 'template'])->name('produk.template');
        Route::post('produk/import', [ProductImportController::class, 'store'])->name('produk.import.store');
        Route::get('produk/export', [ProductController::class, 'exportCsv'])->name('produk.export');
        Route::get('produk/cetak', [ProductController::class, 'printList'])->name('produk.print');
        Route::resource('produk', ProductController::class)
            ->except('show')
            ->parameters(['produk' => 'product']);

        Route::resource('kategori', \App\Http\Controllers\CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['kategori' => 'category']);
        Route::resource('pengeluaran', ExpenseController::class)
            ->only(['index', 'store', 'destroy'])
            ->parameters(['pengeluaran' => 'expense']);

        Route::resource('pengguna', UserController::class)
            ->only(['index', 'create', 'store', 'edit', 'update'])
            ->parameters(['pengguna' => 'user']);

        Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');

        Route::get('/log', [ActivityLogController::class, 'index'])->name('log.index');
    });
});
