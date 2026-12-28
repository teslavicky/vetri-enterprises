<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

use App\Models\InvoiceDocument;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WishlistController;

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductPriceController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\PurchaseReturnController;
use App\Http\Controllers\Admin\InvoiceDocumentController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ReportController;

// WEBSITE HOME
Route::get('/', function () {
    $products = \App\Models\Product::with(['images', 'prices', 'inventory'])
        ->where('is_active', true)
        ->latest()
        ->take(12)
        ->get();

    return view('welcome', compact('products'));
});

// PRODUCT DETAILS
Route::get('/product/{product:slug}', function (\App\Models\Product $product) {
    $product->load(['images', 'prices', 'inventory']);
    return view('product-details', compact('product'));
})->name('product.details');

// CART ROUTES
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// CHECKOUT ROUTES
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/place', [CheckoutController::class, 'place'])->name('checkout.place');

// CUSTOMER DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// CUSTOMER MY ORDERS + ESTIMATE PDF
Route::middleware('auth')->group(function () {

    Route::get('/my-orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/my-orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::get('/my-orders/{order}/estimate', [OrderController::class, 'estimate'])
        ->name('customer.orders.estimate');
});

// CUSTOMER INVOICE DOCUMENTS
Route::middleware('auth')->group(function () {

    Route::get('/my-invoice-documents/{invoiceDocument}/view', function (InvoiceDocument $invoiceDocument) {

        abort_unless((int) $invoiceDocument->user_id === (int) auth()->id(), 403);

        abort_unless(
            Storage::disk('public')->exists($invoiceDocument->file_path),
            404
        );

        return Storage::disk('public')->response(
            $invoiceDocument->file_path,
            basename($invoiceDocument->file_path),
            ['Content-Disposition' => 'inline']
        );

    })->name('customer.invoices.view');

    Route::get('/my-invoice-documents/{invoiceDocument}/download', function (InvoiceDocument $invoiceDocument) {

        abort_unless((int) $invoiceDocument->user_id === (int) auth()->id(), 403);

        abort_unless(
            Storage::disk('public')->exists($invoiceDocument->file_path),
            404
        );

        return Storage::disk('public')->download(
            $invoiceDocument->file_path,
            basename($invoiceDocument->file_path)
        );

    })->name('customer.invoices.download');
});

// CUSTOMER WISHLIST
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/remove/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

// CUSTOMER PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN ROUTES
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // ORDER MANAGEMENT
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        // ADMIN ESTIMATE PDF DOWNLOAD
        Route::get('/orders/{order}/estimate', [AdminOrderController::class, 'estimate'])
            ->name('orders.estimate');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::post('/orders/{order}/confirm-payment', [AdminOrderController::class, 'confirmPayment'])
            ->name('orders.confirm-payment');

        Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])
            ->name('orders.cancel');

        // ORDER STATUS MANAGEMENT
        Route::post('/orders/{order}/status/{status}', [AdminOrderController::class, 'updateStatus'])
            ->whereIn('status', ['processing', 'shipped', 'delivered'])
            ->name('orders.update-status');

        // PRODUCT MANAGEMENT
        Route::resource('products', ProductController::class)->except(['show']);

        // PRODUCT PRICE MANAGEMENT
        Route::get('/products/{product}/prices', [ProductPriceController::class, 'index'])
            ->name('products.prices.index');

        Route::post('/products/{product}/prices', [ProductPriceController::class, 'store'])
            ->name('products.prices.store');

        Route::delete('/product-prices/{price}', [ProductPriceController::class, 'destroy'])
            ->name('product-prices.destroy');

        // CATEGORY PRODUCT TRANSFER
        Route::post('/categories/{category}/transfer-products', [CategoryController::class, 'transferProducts'])
            ->name('categories.transfer-products');

        // CATEGORY MANAGEMENT
        Route::resource('categories', CategoryController::class)->except(['show']);

        // BRAND MANAGEMENT
        Route::resource('brands', BrandController::class)->except(['show']);

        // INVENTORY MANAGEMENT
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::put('/inventory/{product}', [InventoryController::class, 'update'])->name('inventory.update');

        // SUPPLIER MANAGEMENT
        Route::resource('suppliers', SupplierController::class)->except(['show']);

        // CUSTOMER MANAGEMENT
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
            ->name('customers.destroy');

        Route::get('/customers/create', [CustomerController::class, 'create'])
            ->name('customers.create');

        Route::post('/customers', [CustomerController::class, 'store'])
            ->name('customers.store');

        Route::post('/customers/{customer}/approve', [CustomerController::class, 'approve'])
            ->name('customers.approve');

        Route::post('/customers/{customer}/reject', [CustomerController::class, 'reject'])
            ->name('customers.reject');

        // PURCHASE MANAGEMENT
        Route::resource('purchases', PurchaseController::class)
            ->except(['edit', 'update', 'destroy']);

        // PURCHASE RETURN MANAGEMENT
        Route::get('/purchase-returns', [PurchaseReturnController::class, 'index'])
            ->name('purchase-returns.index');

        Route::get('/purchase-returns/create', [PurchaseReturnController::class, 'create'])
            ->name('purchase-returns.create');

        Route::post('/purchase-returns', [PurchaseReturnController::class, 'store'])
            ->name('purchase-returns.store');

        Route::get('/purchase-returns/{purchaseReturn}', [PurchaseReturnController::class, 'show'])
            ->name('purchase-returns.show');

        // EXPENSE MANAGEMENT
        Route::resource('expenses', ExpenseController::class)
            ->except(['show']);

        // GROSS PROFIT REPORT
        Route::get('/reports/gross-profit', [ReportController::class, 'grossProfit'])
            ->name('reports.gross-profit');

            Route::get('/reports/gross-profit/export', [ReportController::class, 'exportGrossProfit'])
           ->name('reports.gross-profit.export');

        // INVOICE DOCUMENT MANAGEMENT
        Route::get('/invoice-documents', [InvoiceDocumentController::class, 'index'])
            ->name('invoice-documents.index');

        Route::get('/invoice-documents/create', [InvoiceDocumentController::class, 'create'])
            ->name('invoice-documents.create');

        Route::post('/invoice-documents', [InvoiceDocumentController::class, 'store'])
            ->name('invoice-documents.store');

        Route::delete('/invoice-documents/{invoiceDocument}', [InvoiceDocumentController::class, 'destroy'])
            ->name('invoice-documents.destroy');
    });

// AUTHENTICATION ROUTES
require __DIR__.'/auth.php';
