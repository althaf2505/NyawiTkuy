<?php

use App\Http\Controllers\Admin\AdminBankAccountController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDocumentController;
use App\Http\Controllers\Admin\AdminExporterController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\BuyerInquiryController;
use App\Http\Controllers\Buyer\BuyerOrderController;
use App\Http\Controllers\Buyer\BuyerProfileController;
use App\Http\Controllers\Exporter\ExporterDocumentController;
use App\Http\Controllers\Exporter\ExporterInquiryController;
use App\Http\Controllers\Exporter\ExporterOrderController;
use App\Http\Controllers\Exporter\ExporterProductController;
use App\Http\Controllers\Exporter\ExporterProfileController;
<<<<<<< HEAD
=======
use App\Http\Controllers\LocaleController;
>>>>>>> e97a005 (update penampilan)
use App\Http\Controllers\PublicController;
use App\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/products', [PublicController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [PublicController::class, 'product'])->name('products.show');
Route::get('/exporters', [PublicController::class, 'exporters'])->name('exporters.index');
Route::get('/exporters/{business:slug}', [PublicController::class, 'exporter'])->name('exporters.show');
Route::get('/documents/{document}/download', [PublicController::class, 'downloadPublicDocument'])->name('documents.public.download');
Route::view('/about', 'public.about')->name('about');
Route::view('/export-process', 'public.export-process')->name('export-process');
Route::view('/contact', 'public.contact')->name('contact');
Route::post('/contact', [PublicController::class, 'storeContact'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Authentication & Registration Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'createRegisterBuyer'])->name('register');
    Route::post('/register', [AuthController::class, 'registerBuyer']);
    Route::get('/register/exporter', [AuthController::class, 'createRegisterExporter'])->name('register.exporter');
    Route::post('/register/exporter', [AuthController::class, 'registerExporter'])->name('register.exporter.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/email/verify', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware('signed')
        ->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Buyer Workspace Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->as('buyer.')->group(function (): void {
    Route::get('/dashboard', [WorkspaceController::class, 'buyerDashboard'])->name('dashboard');
<<<<<<< HEAD
    Route::get('/profile', [BuyerProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [BuyerProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [BuyerProfileController::class, 'updatePassword'])->name('profile.password');
=======
    Route::get('/settings', [BuyerProfileController::class, 'show'])->name('settings');
    Route::put('/settings/profile', [BuyerProfileController::class, 'update'])->name('profile.update');
    Route::put('/settings/password', [BuyerProfileController::class, 'updatePassword'])->name('profile.password');
    Route::redirect('/profile', '/buyer/settings')->name('profile');
>>>>>>> e97a005 (update penampilan)

    Route::middleware('verified')->group(function (): void {
        Route::get('/inquiries', [BuyerInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/quotations', [BuyerInquiryController::class, 'quotations'])->name('quotations.index');
        Route::get('/inquiries/create', [BuyerInquiryController::class, 'create'])->name('inquiries.create');
        Route::post('/inquiries', [BuyerInquiryController::class, 'store'])->name('inquiries.store');
        Route::get('/inquiries/{inquiry}', [BuyerInquiryController::class, 'show'])->name('inquiries.show');
        Route::post('/inquiries/{inquiry}/respond', [BuyerInquiryController::class, 'respond'])->name('inquiries.respond');

        Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/invoice', [BuyerOrderController::class, 'invoice'])->name('orders.invoice');
        Route::post('/orders/{order}/payment', [BuyerOrderController::class, 'submitPayment'])->name('orders.payment');
        Route::get('/orders/documents/{document}', [BuyerOrderController::class, 'downloadOrderDocument'])->name('orders.documents.download');

        Route::get('/payments', [BuyerOrderController::class, 'payments'])->name('payments.index');
        Route::get('/payments/{payment}/proof', [BuyerOrderController::class, 'downloadPaymentProof'])->name('payments.proof');
        Route::get('/trackings', [BuyerOrderController::class, 'trackings'])->name('trackings.index');
    });
});

/*
|--------------------------------------------------------------------------
| Exporter Workspace Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:exporter'])->prefix('exporter')->as('exporter.')->group(function (): void {
    Route::get('/dashboard', [WorkspaceController::class, 'exporterDashboard'])->name('dashboard');

<<<<<<< HEAD
    Route::get('/profile', [ExporterProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ExporterProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/resubmit', [ExporterProfileController::class, 'resubmitVerification'])->name('profile.resubmit');
    Route::put('/profile/password', [ExporterProfileController::class, 'updatePassword'])->name('profile.password');
=======
    Route::get('/settings', [ExporterProfileController::class, 'show'])->name('settings');
    Route::put('/settings/profile', [ExporterProfileController::class, 'update'])->name('profile.update');
    Route::post('/settings/resubmit', [ExporterProfileController::class, 'resubmitVerification'])->name('profile.resubmit');
    Route::put('/settings/password', [ExporterProfileController::class, 'updatePassword'])->name('profile.password');
    Route::redirect('/profile', '/exporter/settings')->name('profile');
>>>>>>> e97a005 (update penampilan)

    Route::get('/documents', [ExporterDocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [ExporterDocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [ExporterDocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [ExporterDocumentController::class, 'destroy'])->name('documents.destroy');

    Route::get('/products', [ExporterProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ExporterProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ExporterProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ExporterProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ExporterProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}/toggle', [ExporterProductController::class, 'toggleStatus'])->name('products.toggle');
    Route::delete('/products/{product}', [ExporterProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/inquiries', [ExporterInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{inquiry}', [ExporterInquiryController::class, 'show'])->name('inquiries.show');
    Route::post('/inquiries/{inquiry}/quotation', [ExporterInquiryController::class, 'sendQuotation'])->name('inquiries.quotation');
    Route::post('/inquiries/{inquiry}/respond', [ExporterInquiryController::class, 'respondNegotiation'])->name('inquiries.respond');
    Route::post('/inquiries/{inquiry}/reject', [ExporterInquiryController::class, 'rejectInquiry'])->name('inquiries.reject');

    Route::get('/orders', [ExporterOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [ExporterOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/documents', [ExporterOrderController::class, 'storeDocument'])->name('orders.documents.store');
    Route::get('/orders/documents/{document}', [ExporterOrderController::class, 'downloadDocument'])->name('orders.documents.download');
    Route::post('/orders/{order}/trackings', [ExporterOrderController::class, 'storeTracking'])->name('orders.trackings.store');

    Route::get('/payments', [ExporterOrderController::class, 'payments'])->name('payments.index');
    Route::get('/trackings', [ExporterOrderController::class, 'trackings'])->name('trackings.index');
});

/*
|--------------------------------------------------------------------------
| Admin Platform Governance Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->as('admin.')->group(function (): void {
    Route::get('/dashboard', [WorkspaceController::class, 'adminDashboard'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');

    Route::get('/exporters', [AdminExporterController::class, 'index'])->name('exporters.index');
    Route::get('/exporters/{business}', [AdminExporterController::class, 'show'])->name('exporters.show');
    Route::post('/exporters/{business}/verify', [AdminExporterController::class, 'verify'])->name('exporters.verify');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [AdminProductController::class, 'show'])->name('products.show');
    Route::post('/products/{product}/moderate', [AdminProductController::class, 'moderate'])->name('products.moderate');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/documents', [AdminDocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents/{document}/verify', [AdminDocumentController::class, 'verify'])->name('documents.verify');
    Route::get('/documents/{document}/download', [AdminDocumentController::class, 'download'])->name('documents.download');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/orders/documents/{document}', [AdminOrderController::class, 'downloadDocument'])->name('orders.documents.download');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::get('/payments/{payment}/proof', [AdminPaymentController::class, 'downloadProof'])->name('payments.proof');

    Route::get('/bank-accounts', [AdminBankAccountController::class, 'index'])->name('bank-accounts.index');
    Route::post('/bank-accounts', [AdminBankAccountController::class, 'store'])->name('bank-accounts.store');
    Route::put('/bank-accounts/{bankAccount}', [AdminBankAccountController::class, 'update'])->name('bank-accounts.update');
    Route::delete('/bank-accounts/{bankAccount}', [AdminBankAccountController::class, 'destroy'])->name('bank-accounts.destroy');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');
    Route::patch('/reports/contact/{contactMessage}', [AdminReportController::class, 'updateContactStatus'])->name('reports.contact-status');
    Route::get('/logs', [AdminReportController::class, 'activityLogs'])->name('logs.index');

    Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
});
