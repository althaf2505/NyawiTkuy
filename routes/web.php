<?php

use App\Http\Controllers\Admin\AdminBuyerController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDocumentController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminQuotationController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminShipmentController;
use App\Http\Controllers\Admin\AdminSalesRepresentativeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\BuyerOrderController;
use App\Http\Controllers\Buyer\BuyerProfileController;
use App\Http\Controllers\Buyer\BuyerQuotationController;
use App\Http\Controllers\Buyer\BuyerShipmentController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\Sales\SalesProfileController;
use App\Http\Controllers\Sales\SalesWorkspaceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/products', [PublicController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [PublicController::class, 'product'])->name('products.show');
Route::get('/products/documents/{document}', [PublicController::class, 'downloadProductDocument'])->name('products.documents.download');
Route::view('/about', 'public.about')->name('about');
Route::view('/export-process', 'public.export-process')->name('export-process');
Route::view('/contact', 'public.contact')->name('contact');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'createRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Buyer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->as('buyer.')->group(function (): void {
    Route::get('/dashboard', [WorkspaceController::class, 'buyerDashboard'])->name('dashboard');

    // Quotations / RFQs
    Route::get('/quotations', [BuyerQuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/create', [BuyerQuotationController::class, 'create'])->name('quotations.create');
    Route::post('/quotations', [BuyerQuotationController::class, 'store'])->name('quotations.store');
    Route::get('/quotations/{quotation}', [BuyerQuotationController::class, 'show'])->name('quotations.show');
    Route::post('/quotations/{quotation}/respond', [BuyerQuotationController::class, 'respond'])->name('quotations.respond');

    // Orders
    Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/payment', [BuyerOrderController::class, 'submitPayment'])->name('orders.payment');
    Route::get('/payments/{payment}/proof', [BuyerOrderController::class, 'downloadPaymentProof'])->name('payments.proof');
    Route::get('/orders/documents/{document}', [BuyerOrderController::class, 'downloadOrderDocument'])->name('orders.documents.download');

    // Shipments
    Route::get('/shipments', [BuyerShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/{shipment}', [BuyerShipmentController::class, 'show'])->name('shipments.show');

    // Profile & Settings
    Route::get('/profile', [BuyerProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [BuyerProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [BuyerProfileController::class, 'updatePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Admin / Seller Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->as('admin.')->group(function (): void {
    Route::get('/dashboard', [WorkspaceController::class, 'adminDashboard'])->name('dashboard');

    // Products Management
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::post('/products/{product}/documents', [AdminDocumentController::class, 'storeProductDocument'])->name('products.documents.store');
    Route::delete('/products/documents/{document}', [AdminDocumentController::class, 'destroyProductDocument'])->name('products.documents.destroy');

    // Category Management
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::put('/categories', [AdminCategoryController::class, 'update'])->name('categories.update');

    // Quotations / RFQ Management
    Route::get('/quotations', [AdminQuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/{quotation}', [AdminQuotationController::class, 'show'])->name('quotations.show');
    Route::post('/quotations/{quotation}/offer', [AdminQuotationController::class, 'sendOffer'])->name('quotations.offer');
    Route::post('/quotations/{quotation}/respond-counter', [AdminQuotationController::class, 'respondCounter'])->name('quotations.respond-counter');

    // Orders Management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/documents', [AdminDocumentController::class, 'storeOrderDocument'])->name('orders.documents.store');
    Route::delete('/orders/documents/{document}', [AdminDocumentController::class, 'destroyOrderDocument'])->name('orders.documents.destroy');
    Route::get('/orders/documents/{document}', [AdminDocumentController::class, 'downloadOrderDocument'])->name('orders.documents.download');

    // Payments Management
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::get('/payments/{payment}/proof', [AdminPaymentController::class, 'downloadProof'])->name('payments.proof');

    // Shipments Management
    Route::get('/shipments', [AdminShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [AdminShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [AdminShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipment}', [AdminShipmentController::class, 'show'])->name('shipments.show');
    Route::put('/shipments/{shipment}/status', [AdminShipmentController::class, 'updateStatus'])->name('shipments.status');

    // Buyers Management
    Route::get('/buyers', [AdminBuyerController::class, 'index'])->name('buyers.index');
    Route::get('/buyers/{buyer}', [AdminBuyerController::class, 'show'])->name('buyers.show');

    // Sales representatives are created by administrators only; there is no public registration path.
    Route::get('/sales-representatives', [AdminSalesRepresentativeController::class, 'index'])->name('sales-representatives.index');
    Route::post('/sales-representatives', [AdminSalesRepresentativeController::class, 'store'])->name('sales-representatives.store');
    Route::put('/sales-representatives/{salesRepresentative}', [AdminSalesRepresentativeController::class, 'update'])->name('sales-representatives.update');

    // Reports
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');

    // Profile & Account Settings
    Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
});

/* Sales Representative: monitoring & coordination workspace. */
Route::middleware(['auth', 'role:sales_representative'])->prefix('sales')->as('sales.')->group(function (): void {
    Route::get('/dashboard', [SalesWorkspaceController::class, 'dashboard'])->name('dashboard');
    Route::get('/monitoring/{area}', [SalesWorkspaceController::class, 'monitoring'])->name('monitoring');
    Route::get('/profile', [SalesProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [SalesProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [SalesProfileController::class, 'updatePassword'])->name('profile.password');
});
